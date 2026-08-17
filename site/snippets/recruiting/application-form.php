<section id="apply" class="mx-auto max-w-7xl px-6 py-20">

    <div class="grid gap-10 lg:grid-cols-2">

        <div>

            <span class="rounded-full bg-slate-100 px-3 py-1 text-sm font-medium text-slate-700">
                Direktbewerbung
            </span>

            <h2 class="mt-4 text-3xl font-bold tracking-tight md:text-4xl">
                Bewerbung in unter 60 Sekunden
            </h2>

            <p class="mt-4 max-w-xl text-lg text-slate-600">
                Genau so kannst du im Verkauf argumentieren: weniger Felder,
                weniger Absprünge, mehr Bewerbungen.
            </p>

        </div>

        <div class="rounded-[2rem] border border-slate-200 bg-white p-8 shadow-sm">

            <div class="mb-6">
                <h3 class="text-2xl font-bold">
                    Jetzt bewerben
                </h3>

                <p class="mt-2 text-slate-600">
                    Schnell, einfach und ohne komplizierten Prozess.
                </p>

            </div>

            <?php if ($success): ?>

                <div class="mb-6 rounded-xl bg-green-100 p-4 text-green-800">
                    Vielen Dank — wir melden uns in Kürze.
                </div>

            <?php endif ?>

            <?php if ($error): ?>

                <div class="mb-6 rounded-xl bg-red-100 p-4 text-red-800">
                    <?= esc($error) ?>
                </div>

            <?php endif ?>

            <form method="post" class="space-y-5">

                <?php snippet('forms/spam-protection') ?>

                <input
                    type="hidden"
                    name="job_id"
                    id="job_id" />

                <input
                    type="hidden"
                    name="job_title"
                    id="job_title" />

                <div>

                    <label class="mb-2 block text-sm font-medium text-slate-700">
                        Name
                    </label>

                    <input
                        name="name"
                        required
                        type="text"
                        placeholder="Max Mustermann"
                        class="w-full rounded-2xl border border-slate-300 px-4 py-3" />

                </div>

                <div>

                    <label class="mb-2 block text-sm font-medium text-slate-700">
                        Telefonnummer
                    </label>

                    <input
                        name="phone"
                        required
                        type="tel"
                        placeholder="+49 123 456789"
                        class="w-full rounded-2xl border border-slate-300 px-4 py-3" />

                </div>

                <div>

                    <label class="mb-2 block text-sm font-medium text-slate-700">
                        E-Mail
                    </label>

                    <input
                        name="email"
                        required
                        type="email"
                        placeholder="max@example.de"
                        class="w-full rounded-2xl border border-slate-300 px-4 py-3" />

                </div>

                <div>

                    <label class="mb-2 block text-sm font-medium text-slate-700">
                        Nachricht
                    </label>

                    <textarea
                        name="message"
                        rows="5"
                        placeholder="Ich interessiere mich für die Stelle als ..."
                        class="w-full rounded-2xl border border-slate-300 px-4 py-3"></textarea>

                </div>

                <button
                    type="submit"
                    name="apply"
                    class="w-full rounded-2xl bg-slate-900 px-5 py-4 text-sm font-semibold text-white">

                    Bewerbung absenden

                </button>

            </form>

        </div>

    </div>

</section>