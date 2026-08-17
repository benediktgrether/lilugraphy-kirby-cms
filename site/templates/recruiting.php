<?php

// Stellen sind ungelistet (siehe blueprints/pages/job.yml) und haben deshalb
// keine Sortiernummer. `children()` liefert die veröffentlichten Seiten ohne
// Entwürfe, die Reihenfolge entspricht der Jobs-Section im Panel.
//
// Der Filter auf die Vorlage ist nötig, weil unter dieser Seite auch die
// ungelistete Danke-Seite `success` liegt – die war vorher durch `listed()`
// ausgeschlossen.
$jobs = $page->children()->template('job')->sortBy('title', 'asc')
    ->map(function ($job) {

        $benefits = $job->benefits()
            ->toStructure()
            ->map(fn($item) => $item->text()->value())
            ->values();

        $tasks = $job->tasks()
            ->toStructure()
            ->map(fn($item) => $item->text()->value())
            ->values();

        return [
            'id' => $job->uuid()->toString(),
            'title' => $job->title()->value(),
            'location' => $job->location()->value(),
            'department' => $job->department()->value(),
            'type' => $job->type()->value(),

            'benefits' => $benefits,
            'tasks' => $tasks,
        ];
    })
    ->values();

?>

<?php snippet('layout/header') ?>

<div class="min-h-screen">
    <?php
    /*
    snippet('recruiting/benefits-section', ['page' => $page]) 
    */ ?>

    <?php snippet('recruiting/jobs-section', ['page' => $page]) ?>

    <?php snippet('recruiting/application-form', [
        'page' => $page,
        'success' => $success,
        'error' => $error,
    ]) ?>

    <script>
        window.jobs = <?= json_encode($jobs, JSON_UNESCAPED_UNICODE) ?>;
    </script>

</div>

<?php snippet('layout/footer') ?>