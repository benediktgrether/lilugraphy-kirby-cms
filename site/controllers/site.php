<?php

return function ($kirby, $site, $page) {

    if ($kirby->request()->is('POST') === false) {
        return [];
    }

    // Nur POSTs annehmen, die zu einem Formular-Block dieser Seite gehören.
    // Alles andere gehört dem Template-Controller, der danach an der Reihe ist.
    $block = formBlockFromRequest($page);

    if ($block === null) {
        return [];
    }

    try {

        // Honeypot: nichts versenden, aber Erfolg melden
        if (formSpamGuard() === false) {
            return go($page->url() . '?success=1');
        }

        // ausschließlich die im Block definierten Felder auswerten
        $values = formValues($block);

        /*
        Antwortadresse aus dem ersten gültigen E-Mail-Feld
        */

        $email = null;

        foreach ($values as $field) {

            if ($field['value'] !== '' && filter_var($field['value'], FILTER_VALIDATE_EMAIL)) {

                $email = $field['value'];

                break;
            }
        }

        /*
        Mail Body
        */

        $body = "Neue Nachricht von " . $page->url() . "\n\n";

        foreach ($values as $field) {

            $body .= $field['label'] . ": " . $field['value'] . "\n";
        }

        $kirby->email([

            'to' => 'info@blackforestweb.de',

            'from' => 'info@blackforestweb.de',

            'replyTo' => $email ?? 'info@blackforestweb.de',

            'subject' => 'Neue Formularanfrage',

            'body' => $body

        ]);

        return go(
            $page->url() . '?success=1'
        );
    } catch (Exception $e) {

        return go(
            $page->url() .
                '?error=' .
                urlencode($e->getMessage())
        );
    }
};
