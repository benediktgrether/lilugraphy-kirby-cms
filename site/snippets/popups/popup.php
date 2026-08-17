<?php

/**
 * Markup of a single popup.
 *
 * The whole configuration travels to the browser as data attributes – there is
 * no inline javascript and no global config object, so several popups never
 * interfere with each other.
 *
 * @var Kirby\Cms\Page $popup
 * @var bool $preview render for the dashboard preview: open at once, ignore
 *                    frequency and consent
 */

$preview ??= false;
$image   = $popup->popupImage()->toFile();
$link    = $popup->buttonLink()->toUrl();

?>
<dialog
    class="popup"
    data-popup="<?= esc($popup->popupStorageKey()) ?>"
    data-trigger="<?= esc($popup->trigger()->or('load')->value()) ?>"
    data-delay="<?= $popup->triggerDelay()->toInt() ?>"
    data-scroll="<?= $popup->triggerScroll()->or(50)->toInt() ?>"
    data-frequency="<?= esc($popup->frequency()->or('session')->value()) ?>"
    data-days="<?= $popup->frequencyDays()->or(30)->toInt() ?>"
    data-priority="<?= $popup->priority()->toInt() ?>"
    data-consent="<?= esc($popup->popupConsentCategory()) ?>"
    data-close-backdrop="<?= $popup->closeOnBackdrop()->toBool(true) ? 'true' : 'false' ?>"
    data-close-escape="<?= $popup->closeOnEscape()->toBool(true) ? 'true' : 'false' ?>"
    <?= $preview ? 'data-popup-preview="true"' : '' ?>
    aria-labelledby="<?= esc($popup->popupStorageKey()) ?>-title">

    <button type="button" class="popup__close" data-popup-close aria-label="Popup schließen">
        <svg viewBox="0 0 20 20" aria-hidden="true" focusable="false">
            <path d="M5 5l10 10M15 5L5 15" />
        </svg>
    </button>

    <?php if ($image): ?>
        <img
            class="popup__image"
            src="<?= $image->extension() === 'svg' ? $image->url() : $image->resize(960)->url() ?>"
            alt="<?= $image->alt()->esc() ?>"
            loading="lazy">
    <?php endif ?>

    <div class="popup__body">
        <?php if ($popup->headline()->isNotEmpty()): ?>
            <h2 class="popup__headline" id="<?= esc($popup->popupStorageKey()) ?>-title">
                <?= $popup->headline()->esc() ?>
            </h2>
        <?php endif ?>

        <?php if ($popup->text()->isNotEmpty()): ?>
            <div class="popup__text">
                <?= $popup->text()->kirbytext() ?>
            </div>
        <?php endif ?>

        <?php if ($link && $popup->buttonLabel()->isNotEmpty()): ?>
            <a
                class="popup__button"
                href="<?= esc($link) ?>"
                <?= $popup->buttonTarget()->toBool() ? 'target="_blank" rel="noopener noreferrer"' : '' ?>>
                <?= $popup->buttonLabel()->esc() ?>
            </a>
        <?php endif ?>
    </div>
</dialog>
