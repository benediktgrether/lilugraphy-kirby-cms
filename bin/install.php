#!/usr/bin/env php
<?php

/**
 * Content-Installer
 *
 * Legt genau die Inhalte an, die für den Betrieb nötig sind: die Container,
 * ohne die Panel-Bereiche eine Exception werfen, die Fehlerseite und eine
 * leere Startseite. Bewusst keine Beispielinhalte – das hier ist der leere
 * Starter, aus dem neue Projekte hervorgehen.
 *
 * Der Ordner `content/` ist in `.gitignore` ausgeschlossen und liegt auf einem
 * frischen Server deshalb nicht vor.
 *
 * Aufruf im Projektverzeichnis:
 *
 *   php bin/install.php
 *   composer seed
 *
 * Das Skript ist idempotent: bereits vorhandene Seiten und bereits gepflegte
 * Felder werden nie überschrieben. Es kann also gefahrlos erneut laufen, etwa
 * nach einem Deployment.
 */

declare(strict_types=1);

use Kirby\Cms\App;
use Kirby\Cms\Page;
use Kirby\Cms\Site;
use Kirby\Uuid\Uuid;

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Dieses Skript läuft nur auf der Kommandozeile.');
}

$root = dirname(__DIR__);

require $root . '/kirby/bootstrap.php';

// Das Git-Content-Plugin hängt sich in `page.create:after` & Co. und ruft für
// jede Änderung `git add` im Content-Ordner auf. Beim Seeding ist das doppelt
// falsch: `content/` ist in `.gitignore` ausgeschlossen (der Aufruf schlägt fehl
// und bricht den Lauf mitten drin ab) und hunderte Einzel-Commits will hier
// ohnehin niemand. Für den CLI-Lauf wird das Plugin deshalb abgeschaltet.
$kirby = new App([
    'roots'   => ['index' => $root],
    'options' => ['thathoff.git-content.disable' => true],
]);

// almighty user: das Skript läuft, bevor ein Panel-Account existiert
$kirby->impersonate('kirby');

$site    = $kirby->site();
$created = 0;
$kept    = 0;

function report(bool $isNew, string $label, string $note = ''): void
{
    global $created, $kept;

    $isNew ? $created++ : $kept++;

    printf(
        "  %s %-34s %s\n",
        $isNew ? '+' : '=',
        $label,
        $isNew ? ($note !== '' ? $note : 'angelegt') : 'bereits vorhanden'
    );
}

/**
 * Legt eine Seite an, falls sie noch nicht existiert.
 *
 * @param string $status draft | unlisted | listed
 */
function ensurePage(
    Site|Page $parent,
    string $slug,
    string $template,
    array $content,
    string $status = 'draft',
    int|null $num = null
): Page {
    $label = ($parent instanceof Page ? $parent->id() . '/' : '') . $slug;

    if ($existing = $parent->childrenAndDrafts()->find($slug)) {
        report(false, $label);
        return $existing;
    }

    // Kirby verbietet jede Statusänderung der Fehlerseite – auch beim
    // Anlegen. Sie wird deshalb unter einem temporären Slug veröffentlicht
    // und erst danach umbenannt; zu diesem Zeitpunkt ist sie noch nicht die
    // Fehlerseite und die Regel greift nicht.
    $isErrorPage = $parent instanceof Site
        && $slug === $parent->errorPageId()
        && $status !== 'draft';

    // Bricht ein Lauf zwischen `createChild()` und `changeSlug()` ab, bleibt die
    // Fehlerseite unter dem temporären Slug liegen. Der nächste Lauf würde dann
    // an einem Duplikat scheitern – deshalb hier zuerst aufräumen.
    if ($isErrorPage === true) {
        if ($stale = $parent->childrenAndDrafts()->find($slug . '-tmp')) {
            $page = $stale->changeSlug($slug);
            report(true, $label, 'repariert (' . $status . ')');
            return $page;
        }
    }

    $page = $parent->createChild([
        'slug'     => $isErrorPage ? $slug . '-tmp' : $slug,
        'template' => $template,
        'content'  => $content,
        'isDraft'  => $status === 'draft',
    ]);

    if ($status === 'listed') {
        $page = $page->changeStatus('listed', $num);
    }

    if ($isErrorPage === true) {
        $page = $page->changeSlug($slug);
    }

    report(true, $label, 'angelegt (' . $status . ')');

    return $page;
}

/**
 * Ergänzt fehlende Felder, ohne gepflegte Werte anzufassen. Wird sowohl für
 * `site.txt` als auch für einzelne Seiten genutzt – etwa den Page Builder der
 * Startseite, der erst befüllt werden kann, wenn die verlinkten Seiten und
 * damit ihre UUIDs existieren.
 */
function ensureFields(Site|Page $model, array $values, string $label): Site|Page
{
    $missing = [];

    foreach ($values as $key => $value) {
        if ($model->content()->has($key) === false || $model->content()->get($key)->isEmpty()) {
            $missing[$key] = $value;
        }
    }

    if ($missing === []) {
        report(false, $label);
        return $model;
    }

    report(true, $label, count($missing) . ' Felder ergänzt');

    return $model->update($missing);
}

/**
 * Ein Block im Format, das Kirbys Blocks-Feld erwartet. Hier ungenutzt – der
 * leere Starter legt keine Module an –, aber der Einstiegspunkt, sobald ein
 * Projekt seinen Page Builder vorbefüllen will:
 *
 *   ensureFields($home, [
 *       'builder' => json_encode([
 *           block('hero', ['headline' => '…']),
 *       ]),
 *   ], 'Page Builder (home)');
 */
function block(string $type, array $content): array
{
    return [
        'content'  => $content,
        'id'       => Uuid::generate(),
        'isHidden' => false,
        'type'     => $type,
    ];
}

echo "\nContent-Installer\n";
echo "Projekt: " . $root . "\n\n";

/* ------------------------------------------------------------------ *
 * Systemseiten – ohne sie meldet das Dashboard bzw. das Frontend Fehler
 * ------------------------------------------------------------------ */

echo "Systemseiten\n";

// Container für die Popups. Ohne ihn kann die Sektion im Dashboard-Reiter
// "Popups" ihren Parent nicht auflösen und das Panel zeigt einen Fehler.
$popups = ensurePage($site, 'popups', 'popups', [
    'title' => 'Popups',
], 'unlisted');

// Zentrale Mediathek, auf die mehrere Blueprints per Query zugreifen
ensurePage($site, 'shared-media', 'shared-media', [
    'title' => 'Shared Media',
], 'unlisted');

// Fehlerseite: muss veröffentlicht sein, sonst findet Kirby sie nicht
ensurePage($site, 'error', 'default', [
    'title' => 'Seite nicht gefunden',
    'text'  => '<p>Die aufgerufene Seite existiert nicht. Nutze die Navigation, um weiterzukommen.</p>',
], 'unlisted');

// Container des Outreach-Plugins. Der Panel-Bereich "Outreach" sucht beide
// Seiten per site()->find() und wirft ohne sie eine NotFoundException.
ensurePage($site, 'leads', 'leads', [
    'title' => 'Leads',
], 'unlisted');

ensurePage($site, 'campaigns', 'campaigns', [
    'title' => 'Kampagnen',
], 'unlisted');

/* ------------------------------------------------------------------ *
 * Startseite
 * ------------------------------------------------------------------ */

echo "\nStartseite\n";

$home = ensurePage($site, 'home', 'home', [
    'title' => 'Home',
], 'listed', 1);

// Der Page Builder bleibt bewusst leer: dies ist die Startseite eines leeren
// Starters. Die Module kommen aus dem Block-Paket, das im jeweiligen Projekt
// installiert wird – der Builder in `blueprints/pages/home.yml` schränkt die
// Typen nicht ein und nimmt jedes davon an.
//
// Zum Vorbefüllen in einem konkreten Projekt: `block('<type>', [...])` je
// Modul, das Ganze als JSON in das Feld `builder` (siehe helper oben).

/* ------------------------------------------------------------------ *
 * Grundeinstellungen
 * ------------------------------------------------------------------ */

echo "\nEinstellungen\n";

ensureFields($site, [
    'title' => 'Meine Website',

    // Ticket 002 – Firmendaten und Footer
    'companyName'    => 'Musterfirma GmbH',
    'companyPhone'   => '+49 000 0000000',
    'companyEmail'   => 'info@example.com',
    'companyStreet'  => 'Musterstraße 1',
    'companyZip'     => '00000',
    'companyCity'    => 'Musterstadt',
    'companyCountry' => 'Deutschland',

    // Footer-Navigation bleibt leer: sie verwies auf Impressum und
    // Datenschutz, die es im leeren Starter nicht gibt. Im Panel unter
    // Einstellungen pflegen, sobald die Rechtstexte angelegt sind.

    // Ticket 003 – Cookie Consent
    'consentEnabled'                => 'true',
    'consentCategories'             => 'functionality, experience, measurement, marketing',
    'consentRevision'               => 1,
    'consentDisablePageInteraction' => 'false',

    // Ticket 004 – SEO
    'seoTitleTemplate'      => '%%title%% %%sep%% %%sitename%%',
    'seoTitleSeparator'     => '|',
    'seoDefaultDescription' => 'Bitte eine aussagekräftige Beschreibung der Website hinterlegen.',
    'seoOgEnabled'          => 'true',
    'seoTwitterEnabled'     => 'true',
], 'Einstellungen (site.txt)');

/* ------------------------------------------------------------------ */

echo "\n" . str_repeat('-', 56) . "\n";
printf("  %d neu angelegt, %d unverändert\n\n", $created, $kept);

if ($kirby->users()->count() === 0) {
    echo "  Nächster Schritt: Panel unter /panel aufrufen und den ersten\n";
    echo "  Benutzer anlegen.\n\n";
} else {
    echo "  Fertig. Die Inhalte sind im Panel unter /panel erreichbar.\n\n";
}
