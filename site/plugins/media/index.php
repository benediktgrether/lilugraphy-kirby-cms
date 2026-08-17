<?php

use Kirby\Cms\App as Kirby;
use Kirby\Cms\File;
use Kirby\Cms\Files;
use Kirby\Cms\Find;
use Kirby\Cms\ModelWithContent;
use Kirby\Cms\Page;
use Kirby\Exception\Exception;
use Kirby\Panel\Ui\Buttons\ViewButton;
use Kirby\Toolkit\Escape;

/**
 * Globale und lokale Mediathek (Ticket 008).
 *
 * Global = Dateien der Seite "shared-media", lokal = Dateien der jeweiligen
 * Seite bzw. des Site-Modells. Es gibt keine eigene Medienverwaltung: alles
 * läuft über Kirbys Page-Files, File-Blueprints und den nativen File-Picker.
 */

const MEDIA_LIBRARY_ID = 'shared-media';

/**
 * Lokale Dateien zuerst, danach die Mediathek. Die Sammlungen der Modelle
 * werden dabei nie verändert – `Files::add()` würde die zwischengespeicherte
 * Dateiliste des Modells mutieren.
 */
$pool = function (ModelWithContent $model): Files {

    $library = $model->kirby()->site()->find(MEDIA_LIBRARY_ID);

    $files = $model->files()->values();

    if ($library !== null && $library->is($model) === false) {
        $files = [...$files, ...$library->files()->values()];
    }

    return new Files($files);
};

Kirby::plugin('blackforestweb/media', [

    'siteMethods' => [

        /** Die Mediathek-Seite selbst – Basis für den Dashboard-Reiter */
        'mediaLibraryPage' => function (): Page|null {
            return $this->find(MEDIA_LIBRARY_ID);
        },

        /** Alle globalen Dateien */
        'mediaLibrary' => function (): Files {
            return $this->find(MEDIA_LIBRARY_ID)?->files() ?? new Files([]);
        },

        'mediaFiles' => function () use ($pool): Files {
            return $pool($this);
        },

        'mediaImages' => function () use ($pool): Files {
            return $pool($this)->filterBy('type', 'image');
        },

        'mediaVideos' => function () use ($pool): Files {
            return $pool($this)->filterBy('type', 'video');
        },

    ],

    'pageMethods' => [

        'mediaFiles' => function () use ($pool): Files {
            return $pool($this);
        },

        'mediaImages' => function () use ($pool): Files {
            return $pool($this)->filterBy('type', 'image');
        },

        'mediaVideos' => function () use ($pool): Files {
            return $pool($this)->filterBy('type', 'video');
        },

    ],

    'fileMethods' => [

        /** Liegt die Datei in der Mediathek? */
        'mediaIsGlobal' => function (): bool {
            $parent = $this->parent();

            return $parent instanceof Page && $parent->id() === MEDIA_LIBRARY_ID;
        },

        /** Quelle für die Anzeige im File-Picker */
        'mediaSourceLabel' => function (): string {

            if ($this->mediaIsGlobal() === true) {
                return 'Mediathek';
            }

            $parent = $this->parent();

            return $parent instanceof Page
                ? (string) $parent->title()->value()
                : 'Website';
        },

        /**
         * Alle Modelle, die diese Datei referenzieren.
         *
         * Kirby führt keinen Index über Dateiverwendungen. Gesucht wird deshalb
         * in den Rohwerten des Contents nach der UUID bzw. der Datei-ID – das
         * erfasst einfache Felder, Structures (YAML) und Blocks/Layouts (JSON)
         * gleichermaßen, weil alle als String gespeichert sind.
         */
        'mediaUsages' => function (): array {

            $needles = array_filter([
                $this->uuid()?->toString(),
                $this->id(),
            ]);

            if ($needles === []) {
                return [];
            }

            $site   = $this->kirby()->site();
            $models = [$site, ...$site->index(true)->values()];
            $usages = [];

            foreach ($models as $model) {
                foreach ($model->content()->data() as $value) {
                    if (is_string($value) === false) {
                        continue;
                    }

                    foreach ($needles as $needle) {
                        if (str_contains($value, $needle) === true) {
                            $usages[] = $model;
                            continue 3;
                        }
                    }
                }
            }

            return $usages;
        },

        /** Menschenlesbare Zusammenfassung für Blueprint und Fehlermeldung */
        'mediaUsageLabel' => function (): string {

            $usages = $this->mediaUsages();
            $count  = count($usages);

            if ($count === 0) {
                return 'Diese Datei wird aktuell nirgends verwendet.';
            }

            $titles = array_map(
                fn (ModelWithContent $model) => $model instanceof Page
                    ? (string) $model->title()->value()
                    : 'Website-Einstellungen',
                $usages
            );

            return $count === 1
                ? 'Diese Datei wird aktuell auf 1 Seite verwendet: ' . $titles[0]
                : 'Diese Datei wird aktuell auf ' . $count . ' Seiten verwendet: ' . implode(', ', $titles);
        },

        /**
         * Verschiebt eine lokale Datei in die Mediathek.
         *
         * Kirby kann Dateien nur kopieren (`File::copy()`), nicht verschieben –
         * und die Kopie bekommt eine neue UUID. Damit bestehende Verwendungen
         * nicht brechen, werden sie anschließend auf die neue UUID umgeschrieben
         * und erst danach wird das Original gelöscht.
         */
        'mediaMoveToLibrary' => function (): File {

            if ($this->mediaIsGlobal() === true) {
                return $this;
            }

            $library = $this->kirby()->site()->mediaLibraryPage();

            if ($library === null) {
                throw new Exception(
                    message: 'Die Mediathek wurde nicht gefunden. Bitte zuerst "php bin/install.php" ausführen.'
                );
            }

            if ($library->files()->find($this->filename()) !== null) {
                throw new Exception(
                    message: 'In der Mediathek existiert bereits eine Datei namens "' . $this->filename() . '". Bitte die lokale Datei vorher umbenennen.'
                );
            }

            $oldUuid = $this->uuid()?->toString();
            $oldId   = $this->id();

            $copy = $this->copy($library);

            // Mediathek-Blueprint setzen, sonst fehlt die Datei in der nach
            // `template: media` gefilterten Section
            $copy = $copy->update(['template' => 'media']);

            $newUuid = $copy->uuid()?->toString();

            // Referenzen der alten auf die neue Datei umbiegen
            if ($oldUuid !== null && $newUuid !== null) {
                $site   = $this->kirby()->site();
                $models = [$site, ...$site->index(true)->values()];

                foreach ($models as $model) {
                    $changed = [];

                    foreach ($model->content()->data() as $key => $value) {
                        if (is_string($value) === false) {
                            continue;
                        }

                        $replaced = str_replace([$oldUuid, $oldId], [$newUuid, $copy->id()], $value);

                        if ($replaced !== $value) {
                            $changed[$key] = $replaced;
                        }
                    }

                    if ($changed !== []) {
                        $model->update($changed);
                    }
                }
            }

            $this->delete();

            return $copy;
        },

    ],

    'hooks' => [

        /**
         * Globale Dateien dürfen nicht unbemerkt verschwinden, solange sie noch
         * verwendet werden. Lokale Dateien gehören zu genau einer Seite und
         * werden dort erwartungsgemäß mitgelöscht.
         */
        'file.delete:before' => function (File $file) {

            if ($file->mediaIsGlobal() === false) {
                return;
            }

            if ($file->mediaUsages() === []) {
                return;
            }

            throw new Exception(
                message: $file->mediaUsageLabel() . ' Bitte die Verwendungen zuerst entfernen.'
            );
        },

    ],

    /**
     * Panel-Button "In Mediathek verschieben" samt Bestätigungsdialog.
     *
     * Die Area registriert nur Button und Dialog – sie taucht nicht im Menü
     * auf und bringt keine eigene View mit.
     */
    'areas' => [

        'media' => fn () => [

            'label' => 'Medien',
            'menu'  => false,

            'buttons' => [

                'file.mediaPromote' => function (File $file) {

                    // globale Dateien liegen bereits am Ziel
                    if ($file->mediaIsGlobal() === true) {
                        return null;
                    }

                    if ($file->kirby()->site()->mediaLibraryPage() === null) {
                        return null;
                    }

                    return new ViewButton(
                        icon: 'images',
                        text: 'In Mediathek',
                        title: 'Datei in die zentrale Mediathek verschieben',
                        dialog: $file->panel()->url(true) . '/promote',
                        variant: 'filled',
                    );
                },

            ],

            'dialogs' => [

                'media.promote.page' => [
                    'pattern' => '(pages/[^/]+)/files/(:any)/promote',
                    'load'    => $promoteLoad = function (string $path, string $filename) {

                        $file = Find::file($path, $filename);

                        return [
                            'component' => 'k-text-dialog',
                            'props'     => [
                                'text' => 'Soll <strong>' . Escape::html($file->filename()) . '</strong> in die zentrale Mediathek verschoben werden? '
                                    . 'Bestehende Verwendungen dieser Datei werden automatisch mitgezogen.',
                                'submitButton' => [
                                    'icon'  => 'images',
                                    'text'  => 'Verschieben',
                                    'theme' => 'notice',
                                ],
                            ],
                        ];
                    },
                    'submit' => $promoteSubmit = function (string $path, string $filename) {

                        $file = Find::file($path, $filename);
                        $copy = $file->mediaMoveToLibrary();

                        return [
                            'event'    => 'file.changeName',
                            'redirect' => $copy->panel()->url(true),
                        ];
                    },
                ],

                'media.promote.site' => [
                    'pattern' => '(site)/files/(:any)/promote',
                    'load'    => $promoteLoad,
                    'submit'  => $promoteSubmit,
                ],

            ],

        ],

    ],

]);
