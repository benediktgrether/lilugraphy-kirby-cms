<?php

use Kirby\Cms\App as Kirby;

/**
 * Consent categories of zephir/kirby-cookieconsent that can be
 * switched on and off in the dashboard. "necessary" is always on
 * and read-only and is therefore not part of this list.
 */
$consentCategories = ['functionality', 'experience', 'measurement', 'marketing'];

Kirby::plugin('blackforestweb/tracking', [

    'siteMethods' => [

        /**
         * Whether the cookie consent is switched on in the dashboard.
         * Defaults to true as long as the setting was never saved.
         */
        'consentIsEnabled' => function (): bool {

            if ($this->content()->has('consentEnabled') === false) {
                return true;
            }

            return $this->consentEnabled()->toBool();
        },

        /**
         * The consent categories that are switched on in the dashboard.
         * Defaults to all categories as long as the setting was never saved.
         */
        'consentActiveCategories' => function () use ($consentCategories): array {

            if ($this->content()->has('consentCategories') === false) {
                return $consentCategories;
            }

            return array_values(array_intersect(
                $consentCategories,
                $this->consentCategories()->split()
            ));
        },

        /**
         * Whether scripts of the given category may be rendered at all.
         *
         * Rendering only means that the script is handed to the consent
         * library as a blocked script – it is still the library that
         * decides whether it is executed. Without a consent library
         * there is no way to ask for permission, so nothing is rendered.
         */
        'consentAllows' => function (string $category): bool {

            if ($this->consentIsEnabled() === false) {
                return false;
            }

            return in_array($category, $this->consentActiveCategories(), true);
        },

        /**
         * All additional scripts for the given position ("head" or "body")
         * that are activated and whose consent category is active.
         *
         * Named `…For` on purpose: a site method may not have the same name
         * as the content field it reads, otherwise it calls itself.
         */
        'trackingScriptsFor' => function (string $position): array {

            $scripts = [];

            foreach ($this->content()->get('trackingScripts')->toStructure() as $script) {

                if ($script->active()->toBool() === false) {
                    continue;
                }

                if ($script->position()->value() !== $position) {
                    continue;
                }

                if ($script->code()->isEmpty()) {
                    continue;
                }

                if ($this->consentAllows($script->category()->value()) === false) {
                    continue;
                }

                $scripts[] = $script;
            }

            return $scripts;
        },

    ],

]);
