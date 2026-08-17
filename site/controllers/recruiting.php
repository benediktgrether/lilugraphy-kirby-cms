<?php

return function ($kirby, $site, $page) {
    $success = false;
    $error = null;

    if ($kirby->request()->is('POST')) {

        try {

            // Honeypot: nichts versenden, aber Erfolg melden
            if (formSpamGuard() === false) {
                return go($page->url() . '/success');
            }

            $name = trim((string)get('name'));
            $email = trim((string)get('email'));
            $phone = trim((string)get('phone'));
            $message = trim((string)get('message'));

            $jobTitle = trim((string)get('job_title'));

            if (!$jobTitle) {
                // Stellen sind ungelistet – children() liefert sie, listed() nicht mehr.
                // Die Vorlage grenzt die Danke-Seite `success` aus.
                $jobTitle = $page->children()->template('job')->sortBy('title', 'asc')->first()?->title()->value() ?? 'Unbekannte Stelle';
            }

            if (!$name || !$email) {
                throw new Exception('Bitte alle Pflichtfelder ausfüllen.');
            }

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                throw new Exception('Bitte eine gueltige E-Mail-Adresse eingeben.');
            }

            $kirby->email([

                'to' => 'info@blackforestweb.de',

                'from' => 'info@blackforestweb.de',

                'subject' => 'Neue Bewerbung - ' . $jobTitle,

                'replyTo' => $email,

                'body' =>

                "Neue Bewerbung

Name: $name
E-Mail: $email
Telefon: $phone

Beworben auf:
$jobTitle

Nachricht:
$message
"

            ]);

            return go($page->url() . '/success');
        } catch (Exception $e) {

            $error = $e->getMessage();
        }
    }

    return [

        'success' => $success,

        'error' => $error

    ];
};
