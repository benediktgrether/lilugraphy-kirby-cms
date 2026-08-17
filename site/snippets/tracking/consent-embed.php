<?php

/**
 * Gemeinsamer Klick-Handler für Consent-Platzhalter externer Inhalte
 * (Ticket 009, baut auf der Consent-Logik aus Ticket 003 auf).
 *
 * `[data-consent-accept="kategorie"]` erteilt die Zustimmung für genau diese
 * Kategorie, `[data-consent-preferences]` öffnet den Einstellungsdialog.
 *
 * Es wird bewusst keine eigene Consent-Auswertung aufgebaut: der Handler ruft
 * nur die öffentliche API von vanilla-cookieconsent auf. Das Nachladen des
 * Inhalts übernimmt anschließend der Script-Manager der Library, der die
 * geblockten `type="text/plain"`-Scripts ausführt.
 *
 * Wird von mehreren Blöcken eingebunden, darf aber nur einmal im Dokument
 * stehen.
 */

if (defined('CONSENT_EMBED_JS_RENDERED') === true) {
    return;
}

define('CONSENT_EMBED_JS_RENDERED', true);

?>
<script>
    (function() {
        document.addEventListener('click', function(event) {

            var accept = event.target.closest('[data-consent-accept]');
            var preferences = event.target.closest('[data-consent-preferences]');

            if (!accept && !preferences) {
                return;
            }

            if (!window.CookieConsent) {
                return;
            }

            if (preferences) {
                event.preventDefault();
                window.CookieConsent.showPreferences();
                return;
            }

            event.preventDefault();

            var category = accept.getAttribute('data-consent-accept');

            // Bereits erteilte Zustimmungen mitgeben – acceptCategory() ersetzt
            // die Auswahl vollständig und würde sie sonst zurücknehmen.
            var accepted = window.CookieConsent.getUserPreferences().acceptedCategories || [];

            if (accepted.indexOf(category) === -1) {
                accepted = accepted.concat([category]);
            }

            window.CookieConsent.acceptCategory(accepted);
        });
    })();
</script>
