<?php

use Kirby\Cms\App as Kirby;
use Kirby\Cms\Page;
use Kirby\Cms\Pages;
use Kirby\Filesystem\Dir;
use Kirby\Filesystem\F;

/**
 * Popups are stored as pages below the container page "popups".
 *
 * Page status doubles as the popup status: listed = active, draft = inactive.
 * That way creating, editing, duplicating, deleting and (de)activating are all
 * native panel features.
 */

const POPUPS_PARENT = 'popups';

Kirby::plugin('blackforestweb/popups', [

    'hooks' => [

        /**
         * The dashboard tab resolves its parent through
         * `site.find("popups")` and would raise an exception if the container
         * page is missing. `content/` is not part of the repository, so on a
         * fresh server it does not exist until bin/install.php has run – this
         * makes sure the panel works either way.
         *
         * Runs before any content is read, so Kirby picks the new page up in
         * the same request. Failures are ignored on purpose: a read-only
         * content directory must not take the whole site down.
         */
        'system.loadPlugins:after' => function () {

            $root = $this->root('content') . '/' . POPUPS_PARENT;

            if (Dir::exists($root) === true) {
                return;
            }

            try {
                Dir::make($root);
                F::write($root . '/' . POPUPS_PARENT . '.txt', "Title: Popups\n");
            } catch (Throwable) {
                // content directory not writable – bin/install.php has to run
            }
        },

    ],

    'siteMethods' => [

        /**
         * All active popups, highest priority first.
         */
        'popups' => function (): Pages {

            $parent = $this->find(POPUPS_PARENT);

            if ($parent === null) {
                return new Pages([]);
            }

            return $parent->children()->listed()->sortBy(
                fn ($popup) => $popup->priority()->toInt(),
                'desc'
            );
        },

        /**
         * The popups that may be rendered on the given page, already filtered
         * by display conditions and consent category and sorted by priority.
         */
        'popupsFor' => function (Page $page): Pages {

            // the popup preview pages themselves never carry popups
            if ($page->parent()?->id() === POPUPS_PARENT) {
                return new Pages([]);
            }

            return $this->popups()->filter(
                fn ($popup) => $popup->popupAppliesTo($page) && $popup->popupIsAvailable()
            );
        },

        /**
         * Pages that can be picked as include/exclude condition.
         * Used as the query of the pages fields in pages/popup.yml.
         */
        'popupTargetPages' => function (): Pages {
            return $this->index()->filter(
                fn ($page) => $page->id() !== POPUPS_PARENT
                    && $page->parent()?->id() !== POPUPS_PARENT
            );
        },

    ],

    'pageMethods' => [

        /**
         * Exclude rules always win over include rules.
         */
        'popupAppliesTo' => function (Page $target): bool {

            foreach ($this->excludePages()->toPages() as $excluded) {
                if ($excluded->is($target) === true) {
                    return false;
                }
            }

            if ($this->displayMode()->value() !== 'selected') {
                return true;
            }

            foreach ($this->includePages()->toPages() as $included) {
                if ($included->is($target) === true) {
                    return true;
                }
            }

            return false;
        },

        /**
         * Whether the popup may be delivered at all.
         *
         * Popups marked as technically necessary are always delivered. Every
         * other popup follows the consent rules of ticket 003: if the category
         * is switched off – or the cookie consent as a whole – the popup is not
         * rendered. Whether the visitor actually accepted the category is
         * checked again in the browser before the popup is opened.
         */
        'popupIsAvailable' => function (): bool {

            $category = $this->popupConsentCategory();

            if ($category === 'necessary') {
                return true;
            }

            return $this->site()->consentAllows($category);
        },

        'popupConsentCategory' => function (): string {
            return $this->consentCategory()->or('necessary')->value();
        },

        /**
         * Stable, per-popup storage key. Based on the uuid so that renaming a
         * popup does not make visitors see it again.
         */
        'popupStorageKey' => function (): string {
            return 'popup_' . $this->uuid()->id();
        },

        /**
         * Human readable summary of the display condition for the dashboard.
         */
        'popupConditionLabel' => function (): string {

            if ($this->displayMode()->value() === 'selected') {
                $count = $this->includePages()->toPages()->count();
                $label = $count === 1 ? '1 Seite' : $count . ' Seiten';
            } else {
                $label = 'Gesamte Webseite';
            }

            if ($excluded = $this->excludePages()->toPages()->count()) {
                $label .= ' · ' . $excluded . ' ausgeschlossen';
            }

            return $label;
        },

        /**
         * Human readable summary of the trigger for the dashboard.
         */
        'popupTriggerLabel' => function (): string {

            return match ($this->trigger()->value()) {
                'scroll' => 'Scrolltiefe ' . $this->triggerScroll()->or(50)->toInt() . ' %',
                'exit'   => 'Exit Intent',
                default  => match ($delay = $this->triggerDelay()->toInt()) {
                    0       => 'Seitenaufruf',
                    default => 'Seitenaufruf nach ' . $delay . ' s',
                },
            };
        },

        /**
         * Human readable summary of the display frequency for the dashboard.
         */
        'popupFrequencyLabel' => function (): string {

            return match ($this->frequency()->value()) {
                'session' => 'Einmal pro Session',
                'day'     => 'Einmal pro Tag',
                'days'    => 'Einmal in ' . $this->frequencyDays()->or(30)->toInt() . ' Tagen',
                'once'    => 'Nur einmal',
                default   => 'Bei jedem Besuch',
            };
        },

    ],

]);
