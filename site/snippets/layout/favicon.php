<?php $favicon = $site->favicon()->toFile() ?>
<?php if ($favicon): ?>
    <?php if ($favicon->extension() === 'svg'): ?>
        <link rel="icon" href="<?= $favicon->url() ?>" type="image/svg+xml">
    <?php elseif ($favicon->extension() === 'ico'): ?>
        <link rel="icon" href="<?= $favicon->url() ?>" sizes="any">
    <?php else: ?>
        <link rel="icon" href="<?= $favicon->resize(32, 32)->url() ?>" sizes="32x32" type="<?= $favicon->mime() ?>">
        <link rel="icon" href="<?= $favicon->resize(192, 192)->url() ?>" sizes="192x192" type="<?= $favicon->mime() ?>">
        <link rel="apple-touch-icon" href="<?= $favicon->resize(180, 180)->url() ?>">
    <?php endif ?>
<?php endif ?>
