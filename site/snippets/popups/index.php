<?php

/**
 * Renders all popups that apply to the current page.
 *
 * Which popups arrive here is decided on the server (status, display
 * conditions, consent category). When and how often they open is decided in
 * the browser by assets/js/popups.js.
 */

$popups = $site->popupsFor($page);

if ($popups->count() === 0) {
    return;
}

?>
<?= css('/assets/css/popups.css') ?>

<?php foreach ($popups as $popup): ?>
    <?php snippet('popups/popup', ['popup' => $popup]) ?>
<?php endforeach ?>

<?= js('/assets/js/popups.js', ['defer' => true]) ?>
