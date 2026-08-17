<?php
/** @var Kirby\Cms\Page $lead */
/** @var string $firstname */
/** @var string $lastname */
/** @var string $company */
/** @var string $optoutLink */
/** @var string $message */
?>
<p>Hallo <?= esc($firstname ?: $lastname ?: 'zusammen') ?>,</p>

<?php if (!empty($message)): ?>
    <?= $message ?>
<?php else: ?>
    <p>
        ich wollte mich kurz vorstellen und fragen, ob das Thema moderne Webseiten,
        Kirby CMS oder performante Webentwicklung aktuell für Sie interessant ist.
    </p>

    <p>
        Wir unterstützen Unternehmen dabei, Websites schlanker, schneller und besser wartbar umzusetzen.
    </p>
<?php endif ?>

<p>
    Viele Grüße<br>
    <?= esc(option('blackforestweb.outreach.fromName')) ?>
</p>

<?php snippet('outreach/email-footer', ['optoutLink' => $optoutLink]) ?>
