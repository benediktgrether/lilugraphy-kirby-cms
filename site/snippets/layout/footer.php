<footer class="border-t border-slate-200 py-10">
    <div class="container mx-auto p-4 flex flex-col gap-8 text-sm text-slate-500 md:flex-row md:items-start md:justify-between">

        <address class="space-y-1 not-italic">
            <p class="font-medium text-slate-900"><?= $site->companyName()->or($site->title())->esc() ?></p>

            <?php if ($site->companyStreet()->isNotEmpty()): ?>
                <p><?= $site->companyStreet()->esc() ?></p>
            <?php endif ?>

            <?php $city = trim($site->companyZip()->value() . ' ' . $site->companyCity()->value()) ?>
            <?php if ($city !== ''): ?>
                <p><?= esc($city) ?></p>
            <?php endif ?>

            <?php if ($site->companyCountry()->isNotEmpty()): ?>
                <p><?= $site->companyCountry()->esc() ?></p>
            <?php endif ?>

            <?php if ($site->companyPhone()->isNotEmpty()): ?>
                <p>
                    <a class="hover:text-slate-900" href="tel:<?= esc(preg_replace('/[^\d+]/', '', $site->companyPhone()->value())) ?>">
                        <?= $site->companyPhone()->esc() ?>
                    </a>
                </p>
            <?php endif ?>

            <?php if ($site->companyEmail()->isNotEmpty()): ?>
                <p>
                    <a class="hover:text-slate-900" href="mailto:<?= $site->companyEmail()->esc() ?>">
                        <?= $site->companyEmail()->esc() ?>
                    </a>
                </p>
            <?php endif ?>
        </address>

        <?php if ($site->footerNavigation()->isNotEmpty()): ?>
            <nav aria-label="Footer">
                <ul class="flex flex-col gap-2 md:items-end">
                    <?php foreach ($site->footerNavigation()->toStructure() as $item): ?>
                        <?php if ($url = $item->link()->toUrl()): ?>
                            <li>
                                <a
                                    class="hover:text-slate-900"
                                    href="<?= esc($url) ?>"
                                    <?= $item->target()->toBool() ? 'target="_blank" rel="noopener noreferrer"' : '' ?>>
                                    <?= $item->label()->or($url)->esc() ?>
                                </a>
                            </li>
                        <?php endif ?>
                    <?php endforeach ?>
                </ul>
            </nav>
        <?php endif ?>

    </div>
</footer>

<?php if (file_exists(kirby()->root('index') . '/public/assets/js/app.js')): ?>
    <?= js('/public/assets/js/app.js') ?>
<?php else: ?>
    <?= js('/assets/js/app.js') ?>
<?php endif ?>
<?php snippet('popups/index') ?>

<?php if ($site->consentIsEnabled()): ?>
    <?php /* Loads the consent library and runs it with the configuration from
             the dashboard (see the `ready` callback in site/config/config.php).
             The Google Consent Mode bridge lives in snippets/tracking/head.php
             and hooks into the library's cc:onConsent / cc:onChange events. */ ?>
    <?php snippet('cookieconsentJs') ?>
<?php endif ?>

</body>

</html>