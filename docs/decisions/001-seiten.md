# Decisions – Ticket 001 – Seiten

## Entscheidung: Das Dashboard ist die Kirby Site-View

**Kontext**

Die Roadmap fordert für Phase 01 ein einheitliches Dashboard, über das Seiten,
Einstellungen, Tracking, SEO und Popups gepflegt werden. Es musste festgelegt
werden, ob dafür eine eigene Panel-Area (Vue-Plugin, wie `kirby-outreach`)
gebaut wird oder eine bestehende Kirby-Ansicht genutzt wird.

**Entscheidung**

Das Dashboard ist die Site-View des Panels (`site/blueprints/site.yml`,
Blueprint-Titel „Dashboard"). Jeder Themenbereich der Phase 01 wird als eigener
Tab der Site-View umgesetzt. Ticket 001 belegt den Tab „Seiten".

**Begründung**

- Seiten, globale Einstellungen, Tracking und SEO-Defaults sind fachlich alle
  „Site"-Daten und liegen in Kirby ohnehin in `content/site.txt` bzw. unterhalb
  von `site`. Die Site-View ist damit der native Ort.
- Kirby liefert für Auflistung, Erstellen, Statuswechsel, Löschen inkl.
  Bestätigungsdialog, Empty States, Lade- und Fehlerzustände bereits vollständige
  UI. Eine eigene Panel-Area müsste all das nachbauen.
- Keine neue Abhängigkeit, kein zusätzlicher Vue-Build.

**Alternativen**

- Eigene Panel-Area mit eigenen Vue-Views (Pattern von `kirby-outreach`).
  Verworfen: hoher Aufwand, doppelte Implementierung von Kirby-Kernfunktionen,
  und laut Ticket-Vorgabe sollen keine parallelen Lösungen zu vorhandener
  Funktionalität entstehen.
- Eine Container-Page „Seiten" im Content-Baum. Verworfen: würde die URL-Struktur
  aller Seiten verändern.

**Auswirkungen**

Tickets 002–005 hängen ihre Bereiche als weitere Tabs an `site/blueprints/site.yml`
an (jeweils als eigene Datei unter `site/blueprints/tabs/`). Sollte die Tab-Leiste
unübersichtlich werden, ist der spätere Umzug einzelner Bereiche in eine eigene
Area möglich, ohne die Datenhaltung zu ändern.

---

## Entscheidung: Ein Tab „Seiten" mit drei `pages`-Sections

**Kontext**

Das Ticket verlangt eine Trennung der Seitenübersicht nach Draft, Unlisted und
Public. Kirby unterstützt keine verschachtelten Tabs, die Trennung musste also
entweder über drei gleichrangige Tabs der Site-View oder über drei Abschnitte
innerhalb eines Tabs erfolgen.

**Entscheidung**

Ein Tab „Seiten" (`tabs/pages.yml`) als erster Eintrag des Dashboards, darin
drei untereinanderliegende `pages`-Sections mit
`status: draft` / `unlisted` / `listed` und den Überschriften „Entwürfe",
„Ungelistet" und „Veröffentlicht".

> Ursprünglich waren dies drei separate Tabs (`pages-drafts.yml`,
> `pages-unlisted.yml`, `pages-listed.yml`). Auf Wunsch des Auftraggebers wurde
> nach Abschluss von Ticket 004 auf einen gemeinsamen Tab umgestellt – analog zur
> Gliederung des Tracking-Tabs in „Tracking-Dienste" und „Cookie Consent".

**Begründung**

- Alle Seiten sind auf einen Blick sichtbar, ohne zwischen Reitern zu wechseln;
  die Statustrennung bleibt durch die Überschriften erhalten.
- Das Dashboard hat dadurch vier Tabs (Seiten, Einstellungen, Tracking, SEO)
  statt sieben – die Konfigurationsbereiche stehen gleichrangig neben dem
  Inhaltsbereich.
- `status` ist eine native Prop der `pages`-Section; die Filterung passiert im
  `PagesCollector` und nicht in einer eigenen Query. Sortierung und Suche bleiben
  dadurch funktionsfähig (eine `query` würde die Sortierung deaktivieren).

**Alternativen**

- Drei gleichrangige Tabs (ursprüngliche Umsetzung). Verworfen: erzwingt einen
  Reiterwechsel für einen Gesamtüberblick und hätte das Dashboard auf sieben
  Tabs anwachsen lassen.
- Eine Section mit `status: all` und einer Statusspalte. Verworfen: keine
  sichtbare Trennung nach Status.

**Auswirkungen**

Die drei Sections behalten ihre Namen (`drafts`, `unlisted`, `listed`), das
Verhalten aus den folgenden Entscheidungen (Anlegen nur im Entwurfsbereich,
`templatesIgnore`, manuelle Sortierung nur bei veröffentlichten Seiten) bleibt
unverändert. Neue Seiten-Templates müssen weiterhin in die `create`-Liste der
Entwurfs-Section aufgenommen werden.

---

## Entscheidung: Site-Blueprint an den von Kirby erwarteten Pfad verschoben

**Kontext**

Der Site-Blueprint lag unter `site/blueprints/site/site.yml`. Kirby lädt den
Site-Blueprint über `Blueprint::find('site')` ausschließlich aus
`site/blueprints/site.yml`. Die Datei wurde also nie geladen; das Panel zeigte
stattdessen den Core-Default aus `Kirby\Cms\Core::blueprints()` an, der zufällig
fast identisch aussah (Titel „Site" + eine `pages`-Section).

**Entscheidung**

Die Datei wurde nach `site/blueprints/site.yml` verschoben, das leere
Verzeichnis `site/blueprints/site/` entfernt.

**Begründung**

Ohne die Verschiebung hätte keine der Änderungen aus diesem und den folgenden
Tickets im Panel gewirkt. Die alte Datei war toter Code, der wie eine
verbindliche Konfiguration aussah.

**Alternativen**

Beide Dateien behalten. Verworfen: eine nie geladene Blueprint-Datei ist eine
Fehlerquelle für alle Folgetickets.

**Auswirkungen**

Der bisher dort hinterlegte Ausschluss `site.children.not('leads', 'campaigns')`
war folglich nie aktiv. Die Absicht wurde übernommen, siehe nächste Entscheidung.

---

## Entscheidung: `leads` und `campaigns` per `templatesIgnore` ausblenden

**Kontext**

Das Plugin `kirby-outreach` verwaltet die Seiten `leads` und `campaigns` in einer
eigenen Panel-Area. Der (nie aktive) alte Site-Blueprint wollte diese Seiten aus
der Seitenübersicht ausschließen.

**Entscheidung**

Alle drei Status-Sections setzen `templatesIgnore: [leads, campaigns]`.

**Begründung**

`templatesIgnore` filtert im Collector nach `intendedTemplate` und ist mit dem
`status`-Filter kombinierbar – anders als eine `query`, die den Status-Filter
ersetzen und die Sortierung deaktivieren würde. Die ursprüngliche Absicht bleibt
erhalten, die Outreach-Daten bleiben über ihre eigene Area erreichbar.

**Alternativen**

`query: site.children.not('leads', 'campaigns')`. Verworfen: schließt sich mit
dem Statusfilter und der Sortierung aus.

**Auswirkungen**

Weitere vom Panel-seitig separat verwaltete Seitentypen müssen künftig ebenfalls
in `templatesIgnore` ergänzt werden. `shared-media` wurde bewusst **nicht**
ausgeschlossen, da diese Seite sonst im Panel nicht mehr erreichbar wäre.

---

## Entscheidung: Anlegen neuer Seiten nur im Entwurfs-Abschnitt

**Kontext**

Das Ticket verlangt, dass neue Seiten aus der Übersicht heraus erstellt werden
und dabei standardmäßig den Status Draft erhalten.

**Entscheidung**

Der „Hinzufügen"-Button erscheint nur im Abschnitt „Entwürfe". Das ist Kirbys
natives Verhalten: die `add`-Prop der `pages`-Section blendet den Button aus,
wenn der Status der Section nicht zum Erstellungsstatus der erlaubten Blueprints
passt. Es war keine eigene Konfiguration nötig.

**Begründung**

Ein Anlegen-Button in den Abschnitten „Ungelistet"/„Veröffentlicht" würde eine
Seite erzeugen, die anschließend nicht im jeweiligen Abschnitt erscheint. Der Draft-Default
kommt ebenfalls von Kirby – neu erstellte Seiten sind immer Entwürfe.

**Alternativen**

`create.status` in den Page-Blueprints auf `listed` setzen, um direkt zu
veröffentlichen. Verworfen: widerspricht dem Ticket.

**Auswirkungen**

Keine.

---

## Entscheidung: Templates für neue Seiten auf Top-Level-Blueprints begrenzt

**Kontext**

Ohne Einschränkung bietet Kirby beim Anlegen alle Page-Blueprints an, also auch
`job`, `article` (Unterseiten von `recruiting`/`blog`), `home` und
`shared-media`.

**Entscheidung**

Die Entwurfs-Section setzt `create: [default, blog, recruiting]`.

**Begründung**

Nur diese Blueprints sind auf oberster Ebene fachlich sinnvoll. `templates` wurde
bewusst nicht gesetzt, damit die Liste weiterhin *alle* vorhandenen Seiten
anzeigt (z. B. `home`, `shared-media`) – eingeschränkt wird ausschließlich das
Anlegen.

**Alternativen**

Keine Einschränkung. Verworfen: erlaubt das Anlegen von Job- oder Artikelseiten
im Wurzelverzeichnis.

**Auswirkungen**

Neue Top-Level-Templates aus späteren Tickets (z. B. eine Popup-Seite aus
Ticket 005, falls sie als Page modelliert wird) müssen hier ergänzt werden –
oder bewusst nicht, wenn sie nicht frei anlegbar sein sollen.

---

## Entscheidung: Panel-Sprache auf Deutsch

**Kontext**

Das Dashboard richtet sich an Kunden, die Tickets und Beschriftungen sind
deutsch. Lösch-Bestätigung, Statuswähler, Lade- und Fehlermeldungen kommen
jedoch aus Kirbys Panel-Übersetzungen.

**Entscheidung**

`panel.language => 'de'` in `site/config/config.php`.

**Begründung**

Kirbys deutsche Übersetzungen decken die im Ticket geforderten Begriffe bereits
exakt ab (`Entwurf`, `Ungelistet`, `Öffentlich`) und liefern verständliche
deutsche Lösch-Bestätigungen und Fehlermeldungen, ohne eigene Übersetzungen.

**Alternativen**

Eigene Labels pro Blueprint pflegen. Verworfen: deckt Dialoge und Systemfehler
nicht ab.

**Auswirkungen**

Alle Folgetickets können sich auf deutsche Panel-Texte verlassen; eigene Labels
sind nur für projektspezifische Felder nötig.

---

## Entscheidung: Lade-, Fehler- und Löschbestätigungs-Verhalten wird nicht selbst implementiert

**Kontext**

Das Ticket fordert Ladezustand, verständliche Fehlerdarstellung und eine
Bestätigung vor dem Löschen.

**Entscheidung**

Diese Zustände werden vollständig vom Kirby-Panel übernommen: Skeleton-/
Loading-State der Sections, Fehler-Boxen bei fehlgeschlagenen API-Aufrufen und
der native Lösch-Dialog (`page.delete.confirm`, inkl. Warnung bei Unterseiten).

**Begründung**

Nachbau würde die Panel-UI duplizieren und wäre mit dem Blueprint-Ansatz nicht
vereinbar.

**Alternativen**

Eigene Vue-Komponenten. Verworfen, siehe erste Entscheidung.

**Auswirkungen**

Home- und Error-Page sind durch Kirbys `PagePermissions` automatisch vor dem
Löschen und (bei der Error-Page) vor Statusänderungen geschützt. Für die
Home-Page stehen entsprechend nur `unlisted` und `listed` zur Auswahl – eine
bewusst akzeptierte Abweichung von „Status kann zwischen allen drei Werten
geändert werden", da eine Homepage als Entwurf die Website unbrauchbar machen
würde.
