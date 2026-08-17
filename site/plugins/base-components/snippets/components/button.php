<?php

/**
 * Einheitlicher Button/Link.
 *
 * @var string $href
 * @var string $label
 * @var string $variant "primary" (Standard) oder "secondary"
 * @var bool   $target  true öffnet in einem neuen Tab
 */

$href    = $href ?? '#';
$label   = $label ?? 'Button';
$variant = $variant ?? 'primary';
$target  = $target ?? false;

$class = $variant === 'secondary'
    ? 'btn-secondary'
    : 'btn';
?>
<a
    class="<?= $class ?>"
    href="<?= esc($href) ?>"
    <?= $target ? 'target="_blank" rel="noopener noreferrer"' : '' ?>><?= esc($label) ?><?php if ($target): ?><span class="sr-only"> (öffnet in neuem Tab)</span><?php endif ?></a>
