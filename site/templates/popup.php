<?php

/**
 * Dashboard preview of a single popup.
 *
 * Reachable through the "Open" button of the popup page in the panel and only
 * for logged in users – an active popup must not add a public page of its own.
 * The popup is rendered in preview mode: it opens right away and neither
 * consent nor display frequency apply.
 */

if ($kirby->user() === null) {
    go($site->url());
}

?>
<?php snippet('layout/header') ?>

<main class="py-16 md:py-24">
    <div class="container mx-auto p-4 max-w-3xl">
        <p class="mb-3 text-sm uppercase tracking-[0.2em] text-slate-500">Popup-Vorschau</p>
        <h1><?= $page->title()->esc() ?></h1>
        <p class="mt-6 text-slate-600">
            Diese Seite dient ausschließlich der Vorschau. Status:
            <strong><?= $page->isListed() ? 'Aktiv' : 'Inaktiv' ?></strong> ·
            <?= esc($page->popupConditionLabel()) ?> ·
            <?= esc($page->popupTriggerLabel()) ?> ·
            <?= esc($page->popupFrequencyLabel()) ?>
        </p>
    </div>
</main>

<?= css('/assets/css/popups.css') ?>
<?php snippet('popups/popup', ['popup' => $page, 'preview' => true]) ?>
<?= js('/assets/js/popups.js', ['defer' => true]) ?>

<?php snippet('layout/footer') ?>
