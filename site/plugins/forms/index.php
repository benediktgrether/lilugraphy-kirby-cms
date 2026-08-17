<?php

use Kirby\Cms\App as Kirby;
use Kirby\Cms\Block;
use Kirby\Cms\Page;
use Kirby\Toolkit\Str;

/**
 * Spam-Schutz für die öffentlichen Formulare.
 *
 * Drei Ebenen, alle ohne Drittanbieter und ohne sichtbare Hürde für Nutzer:
 *
 * 1. CSRF-Token – der Absender muss die Seite vorher wirklich geladen haben
 * 2. Honeypot    – ein für Menschen unsichtbares Feld, das Bots ausfüllen
 * 3. Zeitfalle   – ein signierter Zeitstempel; wer in unter FORM_MIN_SECONDS
 *                  abschickt, hat das Formular nicht gelesen
 *
 * Der Zeitstempel ist mit dem CSRF-Token signiert (HMAC). Ohne Signatur könnte
 * ein Bot einfach eine ältere Zeit mitschicken und die Zeitfalle aushebeln.
 */

/** Feldnamen sind reserviert – im Formular-Block dürfen sie nicht vergeben werden */
const FORM_FIELD_CSRF      = 'csrf';
const FORM_FIELD_HONEYPOT  = 'contact_website';
const FORM_FIELD_TIME      = 'form_started_at';
const FORM_FIELD_SIGNATURE = 'form_signature';

const FORM_RESERVED_FIELDS = [
    FORM_FIELD_CSRF,
    FORM_FIELD_HONEYPOT,
    FORM_FIELD_TIME,
    FORM_FIELD_SIGNATURE,
    'form_id',
];

/** Schneller als ein Mensch das Formular lesen und ausfüllen kann */
const FORM_MIN_SECONDS = 3;

/** Danach gilt das Formular als veraltet (Tab tagelang offen, Replay-Versuch) */
const FORM_MAX_SECONDS = 43200;

if (function_exists('formSignature') === false) {

    /**
     * Signiert den Zeitstempel mit dem sitzungsgebundenen CSRF-Token.
     */
    function formSignature(string $time): string
    {
        return hash_hmac('sha256', $time, csrf());
    }

    /**
     * Prüft eine Formular-Übermittlung.
     *
     * @return bool `false`, wenn der Honeypot ausgelöst hat – dann wird nichts
     *              versendet, dem Absender aber trotzdem Erfolg gemeldet, damit
     *              der Bot nicht lernt, woran es gescheitert ist.
     * @throws Exception bei Problemen, die ein Mensch beheben kann
     */
    function formSpamGuard(): bool
    {
        if (csrf(get(FORM_FIELD_CSRF)) !== true) {
            throw new Exception(
                'Das Formular ist abgelaufen. Bitte die Seite neu laden und noch einmal senden.'
            );
        }

        if (trim((string) get(FORM_FIELD_HONEYPOT)) !== '') {
            return false;
        }

        $time      = (string) get(FORM_FIELD_TIME);
        $signature = (string) get(FORM_FIELD_SIGNATURE);

        if ($time === '' || hash_equals(formSignature($time), $signature) === false) {
            throw new Exception(
                'Das Formular ist abgelaufen. Bitte die Seite neu laden und noch einmal senden.'
            );
        }

        $elapsed = time() - (int) $time;

        if ($elapsed < FORM_MIN_SECONDS) {
            throw new Exception(
                'Das ging uns zu schnell. Bitte noch einmal auf "Senden" klicken.'
            );
        }

        if ($elapsed > FORM_MAX_SECONDS) {
            throw new Exception(
                'Das Formular war zu lange geöffnet. Bitte die Seite neu laden und noch einmal senden.'
            );
        }

        return true;
    }

    /**
     * Der Formular-Block, zu dem die Übermittlung gehört – oder `null`.
     *
     * Ohne diese Zuordnung würde der Site-Controller jeden POST auf jeder Seite
     * als Formularanfrage verschicken. `null` heißt "nicht zuständig": der
     * Site-Controller läuft vor dem Template-Controller und darf dessen POSTs
     * (z. B. das Bewerbungsformular) nicht abfangen.
     */
    function formBlockFromRequest(Page $page): Block|null
    {
        $id = (string) get('form_id');

        if ($id === '' || $page->content()->has('builder') === false) {
            return null;
        }

        $block = $page->builder()->toBlocks()->find($id);

        return $block?->type() === 'form' ? $block : null;
    }

    /**
     * Der Feldname, unter dem ein Formularfeld im HTML und im POST auftaucht.
     */
    function formFieldName($field): string
    {
        return Str::slug((string) $field->name()->value(), '_');
    }

    /**
     * Liest ausschließlich die im Block definierten Felder aus dem POST und
     * validiert sie gegen die Blueprint-Angaben.
     *
     * @return array<int, array{label: string, type: string, value: string}>
     * @throws Exception
     */
    function formValues(Block $block): array
    {
        $values = [];

        foreach ($block->formFields()->toStructure() as $field) {

            $name = formFieldName($field);

            if ($name === '' || in_array($name, FORM_RESERVED_FIELDS, true) === true) {
                continue;
            }

            $value = get($name);

            if (is_array($value) === true) {
                $value = implode(', ', array_map('strval', $value));
            }

            $value = trim((string) $value);
            $type  = $field->type()->value();
            $label = $field->label()->or($name)->value();

            if ($field->required()->toBool() === true && $value === '') {
                throw new Exception('Bitte alle Pflichtfelder ausfüllen.');
            }

            if ($type === 'email' && $value !== '' && filter_var($value, FILTER_VALIDATE_EMAIL) === false) {
                throw new Exception('Bitte eine gültige E-Mail-Adresse eingeben.');
            }

            $values[] = [
                'label' => $label,
                'type'  => $type,
                'value' => $value,
            ];
        }

        return $values;
    }
}

Kirby::plugin('blackforestweb/forms', []);
