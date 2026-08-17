<?php

use Kirby\Cms\App as Kirby;
use Kirby\Cms\Page;
use Kirby\Cms\StructureObject;
use Kirby\Toolkit\Str;
use Kirby\Uuid\Uuid;

/**
 * Hauptnavigation (Ticket 209).
 *
 * Zwei Modi, eine Ausgabe: `navigationItems()` liefert in beiden Fällen
 * dieselbe Struktur, damit `snippets/layout/navigation.php` nicht zwischen
 * automatischer und Custom Navigation unterscheiden muss.
 *
 * Ein Eintrag sieht immer so aus:
 *
 *     [
 *         'label'    => string,
 *         'url'      => string|null,   // null = Gruppe, öffnet nur das Untermenü
 *         'target'   => bool,          // in neuem Tab öffnen
 *         'isActive' => bool,          // genau diese Seite
 *         'isOpen'   => bool,          // diese Seite oder eine darunter
 *         'children' => array,         // gleiche Struktur, maximal eine Ebene tief
 *     ]
 *
 * Die Methoden heißen bewusst nicht `navigation()` oder `navigationMode()`:
 * eine Site-Method mit dem Namen eines Content-Feldes würde sich beim Lesen des
 * Feldes selbst aufrufen (siehe Ticket 003).
 */

/**
 * Zielseite eines Menüeintrags – nur wenn der Link eine Seitenreferenz ist.
 *
 * Gespeichert wird `page://<uuid>`. Die Auflösung passiert hier und nicht über
 * `$field->toUrl()`, weil Kirbys URL-Komponente bei einer gelöschten Seite eine
 * NotFoundException wirft. Ein verwaister Menüeintrag darf die Website aber
 * nicht abschießen.
 */
$targetPage = function (string $value): Page|null {

    if (Str::startsWith($value, 'page://') === false) {
        return null;
    }

    try {
        $model = Uuid::for($value)?->model();
    } catch (Throwable) {
        return null;
    }

    return $model instanceof Page ? $model : null;
};

/**
 * Ein Structure-Eintrag der Custom Navigation wird zum Ausgabe-Eintrag.
 *
 * Gibt `null` zurück, wenn der Eintrag nicht ausgegeben werden darf.
 */
$buildItem = function (
    StructureObject $entry,
    Page|null $current,
    array $children = []
) use ($targetPage): array|null {

    $label = trim((string) $entry->label()->value());

    if ($label === '') {
        return null;
    }

    $value  = trim((string) $entry->link()->value());
    $anchor = Str::slug((string) $entry->anchor()->value());

    $page = null;
    $url  = null;

    if (Str::startsWith($value, 'page://') === true) {

        $page = $targetPage($value);

        // Entwürfe und gelöschte Seiten werden nie verlinkt
        if ($page !== null && $page->isDraft() === false) {
            $url = $page->url();
        }
    } elseif ($value !== '') {

        // http(s), mailto:, tel:, #anker und freie Eingaben stehen so im href
        $url = $value;
    }

    if ($anchor !== '') {
        if ($value === '') {
            // ohne Ziel springt die Marke innerhalb der aktuellen Seite
            $url = '#' . $anchor;
        } elseif ($url !== null && str_contains($url, '#') === false) {
            $url .= '#' . $anchor;
        }
    }

    // Ein Eintrag ohne Ziel ist eine Gruppe. Ohne Unterpunkte hätte er keine
    // Funktion – dann fällt er weg. Das trifft auch den Fall „zeigt auf einen
    // Entwurf": der Eintrag verschwindet, statt den Entwurf zu verlinken.
    if ($url === null && $children === []) {
        return null;
    }

    $isActive = $page !== null
        && $current !== null
        && $current->is($page) === true;

    $isOpen = $isActive
        || ($page !== null && $current !== null && $current->isDescendantOf($page) === true);

    foreach ($children as $child) {
        if ($child['isOpen'] === true) {
            $isOpen = true;
            break;
        }
    }

    return [
        'label'    => $label,
        'url'      => $url,
        'target'   => $entry->target()->toBool(),
        'isActive' => $isActive,
        'isOpen'   => $isOpen,
        'children' => $children,
    ];
};

Kirby::plugin('blackforestweb/navigation', [

    'siteMethods' => [

        /**
         * Läuft die Navigation über die manuell gepflegte Liste?
         * Ohne gespeicherte Einstellung gilt der automatische Modus.
         */
        'navigationIsCustom' => function (): bool {
            return $this->content()->get('navigationMode')->value() === 'custom';
        },

        /**
         * Die fertige Navigation – in beiden Modi gleich aufgebaut.
         */
        'navigationItems' => function () use ($buildItem): array {

            $current = $this->kirby()->site()->page();

            // --- Custom Navigation -------------------------------------------------
            //
            // Bewusst ohne Rückfall auf die automatische Navigation: das Ticket
            // verlangt, dass im Custom-Modus ausschließlich diese Liste zählt.
            // Eine leere Liste bedeutet deshalb "keine Hauptnavigation".
            if ($this->navigationIsCustom() === true) {

                $items = [];

                foreach ($this->content()->get('navigation')->toStructure() as $entry) {

                    $children = [];

                    foreach ($entry->children()->toStructure() as $child) {

                        $built = $buildItem($child, $current);

                        // eine dritte Ebene gibt es nicht, also brauchen
                        // Unterpunkte ohne eigenes Ziel auch keine Gruppe zu sein
                        if ($built !== null && $built['url'] !== null) {
                            $children[] = $built;
                        }
                    }

                    if ($item = $buildItem($entry, $current, $children)) {
                        $items[] = $item;
                    }
                }

                return $items;
            }

            // --- Automatische Navigation -------------------------------------------
            //
            // Unverändert die Logik aus Ticket 007: `listed()` ist bereits die
            // Statusregel, Entwürfe und ungelistete Seiten fallen dadurch heraus.
            // Weil nur über die Kinder einer sichtbaren Seite iteriert wird, kann
            // eine Unterseite nie auf die erste Ebene rutschen.
            $items = [];

            foreach ($this->children()->listed() as $item) {

                $children = [];

                foreach ($item->children()->listed() as $child) {
                    $children[] = [
                        'label'    => (string) $child->title()->value(),
                        'url'      => $child->url(),
                        'target'   => false,
                        'isActive' => $child->isActive(),
                        'isOpen'   => $child->isOpen(),
                        'children' => [],
                    ];
                }

                $items[] = [
                    'label'    => (string) $item->title()->value(),
                    'url'      => $item->url(),
                    'target'   => false,
                    'isActive' => $item->isActive(),
                    'isOpen'   => $item->isOpen(),
                    'children' => $children,
                ];
            }

            return $items;
        },

    ],

]);
