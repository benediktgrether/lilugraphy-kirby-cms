<?php

use Kirby\Cms\App as Kirby;
use Kirby\Cms\File;

/**
 * Resolves the SEO and social media metadata of a page.
 *
 * The global defaults are maintained in the dashboard (site blueprint tab
 * "SEO"), individual pages may override them. Page level SEO fields are not
 * part of this ticket – the resolvers already read them if they exist, so
 * adding them to a page blueprint later is enough to activate the override.
 *
 * Method names must never match the content field they read, otherwise the
 * magic field getter would call the method again.
 */

/**
 * Removes leading/trailing separators and collapses whitespace, so that an
 * empty variable in the title template does not leave a dangling separator.
 */
$tidyTitle = function (string $title, string $separator): string {

    $title = trim(preg_replace('/\s+/u', ' ', $title));

    if ($separator === '') {
        return $title;
    }

    $quoted = preg_quote($separator, '/');

    return trim(preg_replace(
        '/^(?:\s*' . $quoted . '\s*)+|(?:\s*' . $quoted . '\s*)+$/u',
        '',
        $title
    ));
};

/**
 * Returns the value of a content field only if the field exists on the model
 * and is not empty. Pages without an SEO tab simply have no such field.
 */
$optional = function ($model, string $field): string|null {

    if ($model->content()->has($field) === false) {
        return null;
    }

    $value = $model->content()->get($field);

    return $value->isNotEmpty() ? $value->value() : null;
};

Kirby::plugin('blackforestweb/seo', [

    'options' => [
        // no editor setting: the language of the site is a developer decision
        'locale' => 'de_DE',
    ],

    'fields' => [

        /**
         * Search engine and social media preview for the SEO tab of a page.
         *
         * The fallbacks are resolved on the server through the very same
         * methods the frontend uses, so the preview can never drift away from
         * what is actually rendered. The Vue component in index.js overlays
         * the values that are currently typed into the sibling fields.
         */
        'seoPreview' => [

            'props' => [
                /**
                 * search | social
                 */
                'variant' => function (string $variant = 'search') {
                    return in_array($variant, ['search', 'social'], true) ? $variant : 'search';
                },
            ],

            'computed' => [

                'pageUrl' => function (): string {
                    return $this->model()->url();
                },

                /**
                 * The values that apply while the individual fields are empty.
                 */
                'fallbacks' => function () use ($optional): array {

                    $model = $this->model();
                    $site  = $model->site();

                    // resolve against a copy without the page's own SEO values,
                    // otherwise the "fallback" would be the value itself
                    $image = $site->seoOgImage()->toFile()
                        ?? ($model->content()->has('cover') ? $model->content()->get('cover')->toFile() : null);

                    return [
                        'title'             => $model->seoGeneratedTitle(),
                        'description'       => $site->seoFallbackDescription(),
                        'socialTitle'       => $optional($site, 'seoOgTitle') ?? $model->seoGeneratedTitle(),
                        'socialDescription' => $optional($site, 'seoOgDescription') ?? $site->seoFallbackDescription(),
                        'canonicalUrl'      => $model->url(),
                        'image'             => $image?->extension() === 'svg'
                            ? $image->url()
                            : $image?->crop(1200, 630)->url(),
                    ];
                },

            ],

        ],

    ],

    'siteMethods' => [

        /**
         * Website name for SEO metadata. Falls back to the company name from
         * the general settings and finally to the Kirby site title.
         */
        'seoName' => function () use ($optional): string {
            return $optional($this, 'seoSiteName')
                ?? $optional($this, 'companyName')
                ?? (string) $this->title()->value();
        },

        /**
         * Optional shorter name of the website.
         */
        'seoAlternateName' => function () use ($optional): string {
            return $optional($this, 'seoSiteAlternateName') ?? '';
        },

        'seoSeparator' => function () use ($optional): string {
            return $optional($this, 'seoTitleSeparator') ?? '|';
        },

        'seoTitlePattern' => function () use ($optional): string {
            return $optional($this, 'seoTitleTemplate') ?? '%%title%% %%sep%% %%sitename%%';
        },

        /**
         * Global fallback meta description.
         */
        'seoFallbackDescription' => function () use ($optional): string {
            return $optional($this, 'seoDefaultDescription') ?? '';
        },

        /**
         * Open Graph output is on unless it was explicitly switched off.
         */
        'seoOgIsEnabled' => function (): bool {

            if ($this->content()->has('seoOgEnabled') === false) {
                return true;
            }

            return $this->seoOgEnabled()->toBool();
        },

        'seoTwitterIsEnabled' => function (): bool {

            if ($this->content()->has('seoTwitterEnabled') === false) {
                return true;
            }

            return $this->seoTwitterEnabled()->toBool();
        },

        /**
         * Locale for og:locale, e.g. "de_DE".
         */
        'seoLocale' => function (): string {

            if ($this->kirby()->multilang() === true) {
                return $this->kirby()->language()->locale(LC_ALL)
                    ?? $this->kirby()->language()->code();
            }

            return (string) option('blackforestweb.seo.locale', 'de_DE');
        },

        /**
         * Two letter language code for the <html lang> attribute.
         */
        'seoLanguageCode' => function (): string {
            return strtolower(substr($this->seoLocale(), 0, 2));
        },

        /**
         * Company representation for structured data. Reuses the values from
         * the general settings (ticket 002) instead of maintaining them twice.
         */
        'seoOrganization' => function (): array {

            $notEmpty = fn ($value) => $value !== null && $value !== '';

            $data = array_filter([
                '@context'      => 'https://schema.org',
                '@type'         => 'Organization',
                'name'          => $this->seoName(),
                'alternateName' => $this->seoAlternateName(),
                'url'           => $this->url(),
                'email'         => $this->companyEmail()->value(),
                'telephone'     => $this->companyPhone()->value(),
            ], $notEmpty);

            if ($logo = $this->logo()->toFile()) {
                $data['logo'] = $logo->url();
            }

            $address = array_filter([
                'streetAddress'   => $this->companyStreet()->value(),
                'postalCode'      => $this->companyZip()->value(),
                'addressLocality' => $this->companyCity()->value(),
                'addressCountry'  => $this->companyCountry()->value(),
            ], $notEmpty);

            if ($address !== []) {
                $data['address'] = ['@type' => 'PostalAddress'] + $address;
            }

            $sameAs = [];

            foreach ($this->content()->get('seoSocialProfiles')->toStructure() as $profile) {
                if ($profile->url()->isNotEmpty()) {
                    $sameAs[] = $profile->url()->value();
                }
            }

            if ($sameAs !== []) {
                $data['sameAs'] = $sameAs;
            }

            return $data;
        },

    ],

    'pageMethods' => [

        /**
         * The title built from the global pattern, ignoring an individual
         * SEO title of the page. This is what the page falls back to – the
         * SEO tab shows it as the effective value while the field is empty.
         */
        'seoGeneratedTitle' => function () use ($tidyTitle): string {

            $site      = $this->site();
            $separator = $site->seoSeparator();

            $title = $tidyTitle(strtr($site->seoTitlePattern(), [
                '%%title%%'        => (string) $this->title()->value(),
                '%%sitename%%'     => $site->seoName(),
                '%%sitename_alt%%' => $site->seoAlternateName(),
                '%%sep%%'          => $separator,
            ]), $separator);

            return $title !== '' ? $title : $site->seoName();
        },

        /**
         * 1. individual SEO title of the page
         * 2. title generated from the global pattern
         * 3. website name
         */
        'seoMetaTitle' => function () use ($optional): string {
            return $optional($this, 'seoTitle') ?? $this->seoGeneratedTitle();
        },

        /**
         * 1. individual meta description of the page
         * 2. global meta description
         */
        'seoMetaDescription' => function () use ($optional): string {
            return $optional($this, 'seoDescription')
                ?? $this->site()->seoFallbackDescription();
        },

        /**
         * 1. individual social title of the page
         * 2. individual SEO title of the page
         * 3. global default social title
         * 4. generated SEO title
         */
        'seoSocialTitle' => function () use ($optional): string {
            return $optional($this, 'socialTitle')
                ?? $optional($this, 'seoTitle')
                ?? $optional($this->site(), 'seoOgTitle')
                ?? $this->seoMetaTitle();
        },

        /**
         * 1. individual social description of the page
         * 2. individual meta description of the page
         * 3. global default social description
         * 4. global meta description
         */
        'seoSocialDescription' => function () use ($optional): string {
            return $optional($this, 'socialDescription')
                ?? $optional($this, 'seoDescription')
                ?? $optional($this->site(), 'seoOgDescription')
                ?? $this->site()->seoFallbackDescription();
        },

        /**
         * 1. individual social image of the page
         * 2. global Open Graph image
         * 3. the page's own cover image
         */
        'seoSocialImage' => function (): File|null {

            if ($this->content()->has('socialImage') === true) {
                if ($file = $this->content()->get('socialImage')->toFile()) {
                    return $file;
                }
            }

            if ($file = $this->site()->seoOgImage()->toFile()) {
                return $file;
            }

            if ($this->content()->has('cover') === true) {
                if ($file = $this->content()->get('cover')->toFile()) {
                    return $file;
                }
            }

            return null;
        },

        'seoOgType' => function (): string {
            return $this->intendedTemplate()->name() === 'article' ? 'article' : 'website';
        },

        /**
         * 1. individual canonical url of the page
         * 2. the actual public url of the page
         */
        'seoCanonicalUrl' => function () use ($optional): string {
            return $optional($this, 'canonicalUrl') ?? $this->url();
        },

        /**
         * Robots directive, e.g. "noindex, nofollow" – or an empty string when
         * nothing needs to be restricted.
         *
         * Entwürfe sind nur über den Panel-Link erreichbar und dürfen niemals
         * indexiert werden. Das überstimmt die Feldeinstellung, damit die
         * Statuslogik aus Ticket 001 die einzige Wahrheit bleibt.
         */
        'seoRobots' => function () use ($optional): string {

            if ($this->isDraft() === true) {
                return 'noindex, nofollow';
            }

            $directives = [];

            if ($optional($this, 'robotsIndex') === 'noindex') {
                $directives[] = 'noindex';
            }

            if ($optional($this, 'robotsFollow') === 'nofollow') {
                $directives[] = 'nofollow';
            }

            return implode(', ', $directives);
        },

    ],

]);
