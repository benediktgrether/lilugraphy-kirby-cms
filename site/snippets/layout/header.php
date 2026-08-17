<!DOCTYPE html>
<html lang="<?= esc($site->seoLanguageCode()) ?>">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php snippet('seo/head') ?>
    <?php snippet('layout/favicon') ?>
    <?php if (file_exists(kirby()->root('index') . '/public/assets/css/app.css')): ?>
        <?= css('/public/assets/css/app.css') ?>
    <?php else: ?>
        <?= css('/assets/css/app.css') ?>
    <?php endif ?>
    <?= css('/assets/css/navigation.css') ?>
    <?php if ($site->consentIsEnabled()): ?>
        <?php snippet('cookieconsentCss') ?>
    <?php endif ?>
    <?php snippet('tracking/head') ?>
</head>

<body>
    <?php snippet('tracking/body') ?>
    <?php /* `sticky` statt `fixed`: der Header bleibt genauso oben stehen,
             bleibt aber im Textfluss. Bei `fixed` müsste der Seiteninhalt um
             die Headerhöhe nach unten geschoben werden – ein Wert, der bei
             jeder Logogröße neu stimmen müsste.
             Zugleich der Bezugspunkt für das mobile Menü, das per `absolute`
             darunter aufklappt. */ ?>
    <header class="sticky top-0 z-50 border-b border-slate-200 bg-white/90 backdrop-blur">
        <div class="container mx-auto p-4 flex items-center justify-between py-4">
            <?php $logo = $site->logo()->toFile() ?>
            <a class="flex items-center gap-3 text-lg font-semibold" href="<?= $site->url() ?>">
                <?php if ($logo): ?>
                    <img
                        class="h-9 w-auto"
                        src="<?= $logo->extension() === 'svg' ? $logo->url() : $logo->resize(null, 72)->url() ?>"
                        alt="<?= $logo->alt()->or($site->companyName()->or($site->title()))->esc() ?>">
                <?php else: ?>
                    <?= $site->companyName()->or($site->title())->esc() ?>
                <?php endif ?>
            </a>
            <?php snippet('layout/navigation') ?>
        </div>
    </header>