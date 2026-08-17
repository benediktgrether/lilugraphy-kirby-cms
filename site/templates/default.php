<?php snippet('layout/header') ?>

<main>
    <div class="container-site pt-16 md:pt-24">
        <div class="max-w-3xl">
            <p class="mb-3 text-sm tracking-[0.2em] text-slate-500 uppercase">Page</p>
            <h1><?= $page->title()->esc() ?></h1>
        </div>
    </div>

    <?php /* Ohne Einschränkung auf bestimmte Typen: `toBlocks()` sucht zu jedem
             Block das Snippet `blocks/<type>` und fällt sonst auf Kirbys
             Kern-Snippets zurück. Ein neu installiertes Block-Paket rendert
             damit sofort, ohne Änderung an diesem Template.

             Bewusst ohne Container: Block-Pakete bringen Innenabstand und
             vertikalen Rhythmus üblicherweise selbst mit. Braucht ein Paket
             einen Rahmen, gehört er hier drum herum. */ ?>
    <?= $page->builder()->toBlocks() ?>
</main>

<?php snippet('layout/footer') ?>
