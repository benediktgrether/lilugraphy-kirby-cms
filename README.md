# Kirby Agency Starter – Tailwind Edition

A lightweight Kirby starter structure for agency projects with:

- reusable blueprint architecture
- shared fields
- page blueprints
- block blueprints
- shared media page
- component snippets
- Tailwind + Vite setup
- plugin-ready structure for reusable components

## Install

1. Create a fresh Kirby project.
2. Copy the `site/`, `assets/`, and config files into your project.
3. Install frontend deps:

```bash
pnpm install
pnpm dev
```

## Inhalte einrichten (Server-Deployment)

`content/` ist über `.gitignore` ausgeschlossen und liegt auf einem frisch
ausgerollten Server deshalb nicht vor. Das Seed-Skript legt die benötigten
System- und Beispielinhalte an:

```bash
composer seed
# oder
php bin/install.php
```

Angelegt wird bewusst nur das Nötigste – keine Beispielinhalte:

| Seite | Status | Zweck |
| --- | --- | --- |
| `home` | veröffentlicht | Startseite mit leerem Page Builder |
| `error` | ungelistet | 404-Seite |
| `popups` | ungelistet | Container für den Dashboard-Reiter „Popups" – **ohne ihn meldet das Panel einen Fehler** |
| `shared-media` | ungelistet | zentrale Mediathek, wird von mehreren Blueprints per Query genutzt |
| `leads`, `campaigns` | ungelistet | Container des Outreach-Plugins – **ohne sie wirft der Panel-Bereich „Outreach" eine Exception** |

Zusätzlich werden fehlende Grundeinstellungen in `content/site.txt` ergänzt
(Firmendaten, Cookie-Consent- und SEO-Standardwerte). Die Footer-Navigation
bleibt leer, bis Impressum und Datenschutz angelegt sind.

Das Skript ist **idempotent**: vorhandene Seiten und bereits gepflegte Felder
werden nie überschrieben. Es kann nach jedem Deployment erneut laufen.

Danach das Panel unter `/panel` aufrufen und den ersten Benutzer anlegen.

## Block-Pakete einsetzen

Der Starter kommt ohne eigene Blocks. Der Page Builder ist absichtlich **nicht**
auf bestimmte Typen eingeschränkt: `fields/components/page-builder.yml` und
`fields/components/content-blocks.yml` listen keine `fieldsets:` auf. Kirby
bietet damit jeden registrierten Block an – die Kern-Blöcke und alles, was ein
Plugin unter `blocks/<name>` mitbringt.

Ein Block-Paket zu installieren genügt deshalb:

```bash
composer require <hersteller>/<paket>
```

- **Panel:** die neuen Module stehen sofort im Page Builder zur Auswahl
- **Frontend:** `toBlocks()` in den Templates sucht zu jedem Block das Snippet
  `blocks/<type>` und fällt sonst auf Kirbys Kern-Snippets zurück
- **CSS:** `assets/css/app.css` scannt per `@source` alle Plugins, die Utilities
  aus deren Snippets landen also im Build

Bringt ein Paket eigene Component-Klassen oder Design-Tokens mit, in
`assets/css/app.css` importieren – vor dem `@theme`-Block, damit gleichnamige
Projektwerte gewinnen.

Soll ein konkretes Projekt die Auswahl einschränken, in den beiden
Feld-Blueprints `fieldsets:` ergänzen.

## Notes

This ZIP is a **starter scaffold**, not the full Kirby core distribution.
Use it as your agency base setup and place it into a normal Kirby installation.
