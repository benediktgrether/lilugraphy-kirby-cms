<?php

return [

    'debug' => true,


    'panel' => [

        'language' => 'de',

    ],


    'email' => [

        'transport' => [

            'type' => 'smtp',

            'host' => 'localhost',

            'port' => 1025,

            'security' => false,

            'auth' => false,

        ],

    ],


    'zephir.cookieconsent' => [

        // single language setup: the plugin needs to know which
        // of its bundled translations to use
        'language' => [

            'locale' => 'de',

            'direction' => 'ltr',

        ],

    ],


    /**
     * The cookie consent settings are maintained in the dashboard and therefore
     * only known once the site content has been loaded. The `ready` callback is
     * the only place where options may depend on content.
     */
    'ready' => function ($kirby) {

        $site = $kirby->site();

        $active = $site->consentActiveCategories();

        // "necessary" is required by the consent library and stays read-only,
        // every other category is removed by setting it to false
        $categories = [
            'necessary' => [
                'enabled' => true,
                'readOnly' => true,
            ],
        ];

        foreach (['functionality', 'experience', 'measurement', 'marketing'] as $category) {
            $categories[$category] = in_array($category, $active, true) ? [] : false;
        }

        return [
            'zephir.cookieconsent' => [
                'categories' => $categories,
                'revision' => max(1, (int) $site->consentRevision()->or(1)->value()),
                'disablePageInteraction' => $site->consentDisablePageInteraction()->toBool(),
            ],
        ];
    },


    'routes' => [
        [
            'pattern' => 'mail-test',
            'action' => function () {

                kirby()->email([
                    'to' => 'test@test.de',
                    'subject' => 'Test',
                    'body' => 'Hello Mailhog'
                ]);

                return 'Mail sent';
            }
        ]
    ]

];
