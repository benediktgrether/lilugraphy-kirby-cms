<?php snippet('layout/header') ?>

<main class="py-16 md:py-24">
    <div class="container-site">
        <div class="max-w-3xl">
            <p class="mb-3 text-sm uppercase tracking-[0.2em] text-slate-500">Blog</p>
            <h1><?= $page->title()->esc() ?></h1>
        </div>

        <div class="mt-12 grid gap-6 md:grid-cols-2 xl:grid-cols-3">
            <?php /* Artikel sind ungelistet (siehe blueprints/pages/article.yml) und
                     haben damit keine Sortiernummer mehr. `children()` liefert die
                     veröffentlichten Seiten ohne Entwürfe, die Vorlage grenzt
                     Hilfsseiten aus, sortiert wird über das Datumsfeld. */ ?>
            <?php foreach ($page->children()->template('article')->sortBy('date', 'desc') as $article): ?>
                <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <p class="text-sm text-slate-500"><?= $article->date()->toDate('d.m.Y') ?></p>
                    <h2 class="mt-2 text-2xl"><?= $article->title()->esc() ?></h2>
                    <p class="mt-4 text-slate-600"><?= $article->excerpt()->esc() ?></p>
                    <a class="mt-6 inline-flex text-sm font-medium text-slate-900 underline" href="<?= $article->url() ?>">Read article</a>
                </article>
            <?php endforeach ?>
        </div>
    </div>
</main>

<?php snippet('layout/footer') ?>
