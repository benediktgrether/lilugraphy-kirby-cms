<section id="jobs" class="border-y border-slate-200 bg-white">

    <div class="mx-auto max-w-7xl px-6 py-20">

        <div class="mb-10 flex flex-col gap-4">

            <span class="rounded-full bg-slate-100 px-3 py-1 text-sm font-medium text-slate-700">
                Offene Stellen
            </span>

            <h2 class="mt-4 text-3xl font-bold tracking-tight md:text-4xl">
                Finden Sie ihren Job in ihrer Nähe.
            </h2>

        </div>

        <div class="grid gap-10 lg:grid-cols-[1fr_1.1fr]">

            <div>

                <div class="grid gap-4 rounded-3xl border border-slate-200 bg-slate-50 p-5 md:grid-cols-3">

                    <div>

                        <label class="mb-2 block text-sm font-medium text-slate-700">
                            Standort
                        </label>

                        <select id="locationFilter" class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm">

                            <option value="all">
                                Alle Standorte
                            </option>

                            <?php
                            $locations = $page->children()->template('job')->pluck('location', ',', true);
                            foreach ($locations as $location):
                            ?>

                                <option value="<?= $location ?>">
                                    <?= $location ?>
                                </option>

                            <?php endforeach ?>

                        </select>

                    </div>

                    <div>

                        <label class="mb-2 block text-sm font-medium text-slate-700">
                            Bereich
                        </label>

                        <select id="departmentFilter" class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm">

                            <option value="all">
                                Alle Bereiche
                            </option>

                            <?php
                            $departments = $page->children()->template('job')->pluck('department', ',', true);
                            foreach ($departments as $department):
                            ?>

                                <option value="<?= $department ?>">
                                    <?= $department ?>
                                </option>

                            <?php endforeach ?>

                        </select>

                    </div>

                    <div>

                        <label class="mb-2 block text-sm font-medium text-slate-700">
                            Anstellung
                        </label>

                        <select id="typeFilter" class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm">

                            <option value="all">
                                Alle Modelle
                            </option>

                            <?php
                            $types = $page->children()->template('job')->pluck('type', ',', true);
                            foreach ($types as $type):
                            ?>

                                <option value="<?= $type ?>">
                                    <?= $type ?>
                                </option>

                            <?php endforeach ?>

                        </select>

                    </div>

                </div>

                <div id="jobList" class="mt-6 space-y-4"></div>

            </div>

            <div id="jobDetailsPanel" class="rounded-4xl border border-slate-200 bg-slate-50 p-6 shadow-sm">

                <div class="mb-6 flex items-center justify-between">

                    <div>

                        <p class="text-sm font-semibold text-slate-900">
                            Job Details
                        </p>

                        <p class="text-sm text-slate-500">
                            Klicke links auf eine Stelle
                        </p>

                    </div>

                    <span id="detailBadge" class="rounded-full bg-slate-900 px-3 py-1 text-xs font-semibold text-white"></span>

                </div>

                <h3 id="detailTitle" class="text-3xl font-bold tracking-tight"></h3>

                <div class="mt-4 flex flex-wrap gap-3">

                    <span id="detailLocation" class="rounded-full border border-slate-300 px-3 py-1 text-sm text-slate-700"></span>

                    <span id="detailDepartment" class="rounded-full border border-slate-300 px-3 py-1 text-sm text-slate-700"></span>

                </div>

                <div class="mt-8 grid gap-8 md:grid-cols-2">

                    <div>

                        <h4 class="text-lg font-semibold">
                            Das bieten wir
                        </h4>

                        <ul id="detailBenefits" class="mt-4 space-y-3 text-slate-600"></ul>

                    </div>

                    <div>

                        <h4 class="text-lg font-semibold">
                            Deine Aufgaben
                        </h4>

                        <ul id="detailTasks" class="mt-4 space-y-3 text-slate-600"></ul>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>