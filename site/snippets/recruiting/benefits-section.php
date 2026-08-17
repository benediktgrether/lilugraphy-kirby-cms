<section id="benefits" class="mx-auto max-w-7xl px-6 py-20">

    <div class="mx-auto max-w-3xl text-center">

        <span class="rounded-full bg-slate-100 px-3 py-1 text-sm font-medium text-slate-700">
            Warum diese Demo verkauft
        </span>

        <h2 class="mt-4 text-3xl font-bold tracking-tight md:text-4xl">
            <?= $page->benefitsHeadline()->or('Nicht einfach nur eine Website – sondern ein Bewerber-System') ?>
        </h2>

        <p class="mt-4 text-lg text-slate-600">
            <?= $page->benefitsText() ?>
        </p>

    </div>

    <div class="mt-12 grid gap-6 md:grid-cols-3">

        <?php foreach ($page->benefitsItems()->toStructure() as $index => $item): ?>

            <div class="rounded-3xl border border-slate-200 bg-white p-8 shadow-sm">

                <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-2xl bg-slate-900 text-white">
                    <?= $index + 1 ?>
                </div>

                <h3 class="text-xl font-semibold">
                    <?= $item->title() ?>
                </h3>

                <p class="mt-3 leading-7 text-slate-600">
                    <?= $item->text() ?>
                </p>

            </div>

        <?php endforeach ?>

    </div>

</section>