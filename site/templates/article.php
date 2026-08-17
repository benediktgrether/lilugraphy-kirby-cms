<?php snippet('layout/header') ?>

<main class="py-16 md:py-24">
    <article>

        <header class="container mx-auto p-4 max-w-3xl">
            <p class="text-sm text-slate-500"><?= $page->date()->toDate('d.m.Y') ?></p>
            <h1 class="mt-3"><?= $page->title()->esc() ?></h1>

            <?php if ($page->excerpt()->isNotEmpty()): ?>
                <p class="mt-6 text-lg text-slate-600"><?= $page->excerpt()->esc() ?></p>
            <?php endif ?>
        </header>

        <?php if ($image = $page->cover()->toFile()): ?>
            <?php
            $small  = $image->resize(480);
            $medium = $image->resize(768);
            $large  = $image->resize(1200);
            $xlarge = $image->resize(1800);
            ?>
            <div class="container mx-auto mt-8 p-4 max-w-3xl">
                <img class="h-auto w-full rounded-3xl object-cover"
                    src="<?= $medium->url() ?>"
                    srcset="
                        <?= $small->url() ?> 480w,
                        <?= $medium->url() ?> 768w,
                        <?= $large->url() ?> 1200w,
                        <?= $xlarge->url() ?> 1800w"
                    sizes="(max-width: 768px) 100vw, 768px"
                    width="<?= $medium->width() ?>"
                    height="<?= $medium->height() ?>"
                    alt="<?= $image->alt()->or($page->title())->esc() ?>">
            </div>
        <?php endif ?>

        <?php /* Blocks bringen ihre eigene Sektion samt Container mit und werden in
                 der im Panel festgelegten Reihenfolge ausgegeben. Die Ausgabe über
                 die Collection nutzt Kirbys Block-Snippets inklusive Fallback auf
                 die Kern-Snippets – wichtig für Inhalte, die aus dem früheren
                 Writer-Feld übernommen wurden. */ ?>
        <?= $page->text()->toBlocks() ?>

    </article>
</main>

<?php snippet('layout/footer') ?>
