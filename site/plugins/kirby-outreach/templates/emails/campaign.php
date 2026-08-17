<?php
/** @var Kirby\Cms\Page $lead */
/** @var Kirby\Cms\Page $campaign */
/** @var string $optoutLink */
/** @var bool $includeOptOut */
?>
<p>Hallo <?= esc($lead->firstname()->isNotEmpty() ? $lead->firstname()->value() : ($lead->lastname()->isNotEmpty() ? $lead->lastname()->value() : 'zusammen')) ?>,</p>

<?php
$body = $campaign->body()->value();
$body = str_replace(
    ['{firstname}', '{lastname}', '{company}'],
    [
        $lead->firstname()->value(),
        $lead->lastname()->value(),
        $lead->company()->value(),
    ],
    $body
);
echo nl2br(esc($body));
?>

<p>
    Viele Grüße<br>
    <?= esc(option('blackforestweb.outreach.fromName')) ?>
</p>

<?php if ($includeOptOut && $optoutLink): ?>
<?php snippet('outreach/email-footer', ['optoutLink' => $optoutLink]) ?>
<?php endif ?>
