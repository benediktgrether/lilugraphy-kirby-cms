<?php

/**
 * Versteckte Felder für den Spam-Schutz – gehört in jedes öffentliche Formular.
 * Geprüft werden sie serverseitig von `formSpamGuard()`.
 */

$time = (string) time();

?>
<input type="hidden" name="<?= FORM_FIELD_CSRF ?>" value="<?= esc(csrf()) ?>">
<input type="hidden" name="<?= FORM_FIELD_TIME ?>" value="<?= $time ?>">
<input type="hidden" name="<?= FORM_FIELD_SIGNATURE ?>" value="<?= formSignature($time) ?>">

<?php /* absolut positioniert statt display:none – Bots überspringen versteckte Felder sonst teilweise */ ?>
<div aria-hidden="true" style="position:absolute;width:1px;height:1px;overflow:hidden;clip:rect(0 0 0 0);white-space:nowrap">
    <label for="<?= FORM_FIELD_HONEYPOT ?>">Dieses Feld bitte leer lassen</label>
    <input
        type="text"
        id="<?= FORM_FIELD_HONEYPOT ?>"
        name="<?= FORM_FIELD_HONEYPOT ?>"
        value=""
        tabindex="-1"
        autocomplete="off">
</div>
