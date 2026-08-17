# Decisions – Ticket 007 – Subpages & Navigation

## Entscheidung: Ausschließlich die native Kirby-Hierarchie

**Kontext**

Das Ticket verlangt Unterseiten, wechselbare Elternseiten und hierarchische
URLs – und verbietet ausdrücklich eine eigene, parallele Hierarchie.

**Entscheidung**

Es wird keinerlei eigene Struktur eingeführt. Unterseiten sind Kirby-Kindseiten,
das Umhängen läuft über Kirbys `move()` bzw. den Panel-Dialog „Verschieben"
(`page.move`), URLs ergeben sich automatisch aus dem Content-Baum.

**Begründung**

Kirby bringt alles mit: Anlegen von Kindseiten über eine `pages`-Section im
Blueprint der Elternseite, den Verschiebe-Dialog inklusive Berechtigungsprüfung
(`canMove()`, für Home- und Fehlerseite gesperrt), automatische URL-Anpassung
samt mitziehender Enkelseiten und die Sortierung per Sortiernummer.

**Alternativen**

Ein eigenes `parent`-Feld am Seitenmodell. Verworfen: doppelte Wahrheit neben
dem Content-Baum, und die URL müsste selbst gepflegt werden.

**Auswirkungen**

Beim Verschieben zieht der gesamte Unterbaum mit – im Test wanderte
`landingpages` korrekt von `/zz-leistungen/webdesign/landingpages` nach
`/zz-intern/webdesign/landingpages`.

---

## Entscheidung: Parent-Wahl über Anlegeort und Verschiebe-Dialog

**Kontext**

Das Ticket beschreibt eine Parent-Auswahl „beim Erstellen einer neuen Seite".
Kirbys Anlege-Dialog führt `parent` jedoch als verstecktes Feld
(`PageCreateDialog`: `'parent' => Field::hidden()`) und schließt es zusammen mit
`title`, `slug`, `template` und `uuid` explizit von eigenen Zusatzfeldern aus.

**Entscheidung**

Zwei native Wege statt eines eigenen Dialogs:

1. **Anlegen am Ort:** Der Reiter „Seiten" legt auf oberster Ebene an, die neue
   Section „Unterseiten" im Blueprint `default` legt unterhalb der jeweiligen
   Seite an. Der Parent ergibt sich daraus, wo „Hinzufügen" geklickt wird.
2. **Nachträglich ändern:** Der Panel-Dialog „Verschieben" bietet eine
   Seitenauswahl und ändert Parent und URL in einem Schritt.

**Begründung**

Einen eigenen Anlege-Dialog zu registrieren hieße, Kirbys Dialog samt
Validierung, Berechtigungen und Slug-Erzeugung nachzubauen – genau die
Parallellösung, die das Ticket untersagt. Beide nativen Wege zusammen decken die
Anforderung ab: eine Seite kann als Haupt- oder als Unterseite entstehen und die
Zuordnung bleibt jederzeit änderbar.

**Alternativen**

- `create.fields` um ein Parent-Feld erweitern. Nicht möglich, `parent` ist
  reserviert.
- Anlege-Dialog per eigener Route überschreiben. Verworfen, siehe oben.

**Bewusste Abweichung**

Es gibt kein Parent-Dropdown *innerhalb* des Anlege-Dialogs. Wer eine bereits
angelegte Seite umhängen will, nutzt „Verschieben" – ein Klick mehr, dafür
Kirby-Standardverhalten.

---

## Entscheidung: Hierarchische Übersicht über `query` statt `status`

**Kontext**

Die Abschnitte im Reiter „Seiten" nutzten bisher `status: draft|unlisted|listed`
und zeigten damit ausschließlich Seiten der obersten Ebene. Das Ticket verlangt,
dass Unterseiten ihrer Elternseite sichtbar zugeordnet werden.

**Entscheidung**

Die drei Abschnitte beziehen ihre Seiten jetzt über
`query: site.pagesTree("draft"|"unlisted"|"listed")`. Die neue Site-Method
liefert alle Seiten des Status in Baumreihenfolge; `text` rendert den Titel mit
Einrückung und `↳`, eine zusätzliche Spalte zeigt den Pfad der Elternseiten.

**Begründung**

- Eine `pages`-Section kann immer nur die Kinder **eines** Parents auflisten.
  Über mehrere Ebenen führt nur der Weg über eine `query`.
- Die Statusfilterung wandert dabei in die Site-Method, weil Kirby `status` bei
  gesetzter `query` nicht mehr auswertet (`PagesCollector::collectByQuery()`).
  Die Statuslogik selbst bleibt Kirbys `$page->status()` – es entsteht keine
  zweite Definition von „Draft/Unlisted/Public".
- `templatesIgnore` wirkt weiterhin, weil `ModelsCollector::models()` den Filter
  auch auf das Query-Ergebnis anwendet. Die Systemcontainer (`leads`,
  `campaigns`, `popups`) und deren Kinder (`lead`, `campaign`, `popup`) sind
  darüber ausgeblendet.

**Alternativen**

- Zusätzlicher vierter Abschnitt „Seitenstruktur" neben den unveränderten
  Statusabschnitten. Verworfen: zeigt dieselben Seiten doppelt.
- Hierarchie nur über eine Unterseiten-Section pro Seite sichtbar machen.
  Verworfen: das Ticket fordert die Zuordnung in der Übersicht.

**Auswirkungen – bewusst in Kauf genommener Verlust**

Kirby deaktiviert das Drag-Sortieren, sobald eine Section eine `query` nutzt
(`sortable`-Mixin). In der Übersicht lassen sich veröffentlichte Seiten deshalb
nicht mehr per Maus umsortieren. Ersatz gibt es zweifach und nativ: die
Sortierposition im Status-Dialog beim Veröffentlichen sowie die neue Section
„Unterseiten", die innerhalb einer Elternseite weiterhin sortierbar ist. Ein
Drag & Drop quer über verschachtelte Ebenen wäre ohnehin mehrdeutig.

Zusätzlich zeigen die Abschnitte jetzt auch Artikel und Stellen als Unterseiten
ihrer Container. Das ist gewollt: es sind reguläre Inhaltsseiten und die
Übersicht heißt „Seiten".

---

## Entscheidung: Elternspalte zeigt den vollständigen Pfad

**Kontext**

Weil die Abschnitte nach Status gefiltert sind, fehlt die Zeile einer
Elternseite, wenn diese einen anderen Status hat. Im Test stand ein
veröffentlichtes `Webdesign` unterhalb eines ungelisteten `Intern` – eingerückt
direkt unter einer fremden Seite und dadurch missverständlich.

**Entscheidung**

`pagesParentLabel()` liefert den kompletten Pfad der Elternseiten, z. B.
`Intern / Webdesign`.

**Begründung**

Einrückung allein trägt nur, solange die Elternzeile darüber steht. Der Pfad
macht die Zuordnung unabhängig davon eindeutig und kostet eine Spalte.

**Alternativen**

Elternseiten als Kontextzeilen mit fremdem Status einblenden. Verworfen: ein
Abschnitt „Entwürfe", der veröffentlichte Seiten zeigt, widerspricht seiner
Überschrift.

---

## Entscheidung: Navigation als eigener Snippet, zwei Ebenen, rein aus der Struktur

**Kontext**

Die Navigation lag als flache Schleife direkt in `layout/header.php`.

**Entscheidung**

Neuer Snippet `layout/navigation.php`. Er iteriert `$site->children()->listed()`
und je Eintrag `$item->children()->listed()`. Keine Rekursion, keine fest
hinterlegten Einträge.

**Begründung**

- `listed()` ist bereits die Statuslogik aus Ticket 001: Entwürfe und
  ungelistete Seiten fallen automatisch heraus, ohne zweite Prüfung.
- Weil ausschließlich über die Kinder einer **bereits sichtbaren** Seite
  iteriert wird, kann eine veröffentlichte Unterseite einer ausgeblendeten
  Elternseite nie auf die erste Ebene rutschen. Im Test verschwand `Webdesign`
  komplett aus der Navigation, sobald es unter das ungelistete `Intern`
  verschoben wurde – genau das vom Ticket geforderte Verhalten.
- Die Begrenzung auf zwei Ebenen entsteht dadurch, dass es keine dritte
  Schleife gibt, nicht durch eine Tiefenprüfung.
- Die Reihenfolge kommt aus Kirbys Sortiernummern, ohne eigenes `sortBy`.

**Alternativen**

Rekursiver Snippet mit Tiefenbegrenzung. Verworfen: mehr Code für eine
Anforderung, die ausdrücklich bei zwei Ebenen endet.

---

## Entscheidung: Eigenes CSS für das Untermenü

**Kontext**

Das Untermenü braucht Positionierung und ein Ein-/Ausblenden. Das gebaute
Tailwind-Bundle in `public/assets/css/app.css` enthält von den
`group-hover`-Varianten nur `scale-105` und `opacity-100` – ein
`hidden group-hover:block` gäbe es erst nach einem erneuten vite-Build.

**Entscheidung**

`assets/css/navigation.css` als eigenständige Datei, im Header eingebunden.
Öffnen über `:hover` **und** `:focus-within`, auf schmalen Viewports klappt das
Untermenü statisch unter den Eintrag.

**Begründung**

Gleiches Vorgehen wie bei den Popups aus Ticket 005: kein Build-Schritt nötig,
das Ergebnis ist sofort korrekt. `:focus-within` macht das Menü ohne eine Zeile
JavaScript per Tastatur bedienbar.

**Alternativen**

- Tailwind-Klassen und `pnpm build` voraussetzen. Verworfen: die Navigation wäre
  bis zum nächsten Build kaputt.
- Dropdown per JavaScript. Verworfen: unnötig.

**Auswirkungen**

Die äußere Navigation behält ihre bestehenden Tailwind-Klassen, das Layout des
Headers bleibt unverändert. Wandert das Projekt-CSS später vollständig in den
Tailwind-Build, kann `navigation.css` dort aufgehen; die Klassennamen
(`site-nav__*`) bleiben bestehen.

---

## Entscheidung: Unterseiten-Section nur im Blueprint `default`

**Kontext**

Nicht jede Seite soll Unterseiten bekommen können.

**Entscheidung**

Die Section „Unterseiten" (Vorlage `default`, `status: all`) wurde nur in
`pages/default.yml` ergänzt.

**Begründung**

`blog` und `recruiting` verwalten ihre Kinder bereits über eigene Sections mit
passenden Vorlagen; `home` sollte keine Kinder bekommen; `article`, `job` und
`popup` sind Endknoten. `default` ist die generische Inhaltsseite und damit
genau der Fall aus dem Ticket (Leistungen → Webdesign).

**Alternativen**

Unterseiten überall erlauben. Verworfen: erzeugt sinnlose Strukturen wie
Kindseiten unter einem Stellenangebot.

**Auswirkungen**

Innerhalb dieser Section bleibt Drag-Sortieren aktiv (`sortable: true`), sie ist
damit der Ort für die Reihenfolge von Unterseiten.

---

## Nachtrag: Seitenübersicht zurück auf Kirbys Standardansicht

**Kontext**

Die in diesem Ticket gebaute Übersicht (drei nach Status getrennte Abschnitte,
Tabellen-Layout mit eingerückten Titeln, Spalten für Elternpfad, Vorlage und
Änderungsdatum) war dem Auftraggeber zu weit vom Kirby-Standard entfernt.

**Entscheidung**

Der Reiter „Seiten" enthält wieder genau eine `pages`-Section ohne Layout- oder
Query-Anpassungen – also die Ansicht, die Kirby für die Site-View vorsieht.
Erhalten bleiben nur zwei nicht-optische Einstellungen:

- `templatesIgnore` für `leads`, `campaigns` und `popups`, damit Systemcontainer
  nicht in der Liste stehen und dort versehentlich gelöscht werden können
- `create` mit `default`, `blog`, `recruiting`, damit auf oberster Ebene keine
  Stellen- oder Artikelseiten entstehen

Das Plugin `site/plugins/pages` wurde ersatzlos entfernt; seine Methoden
(`pagesTree`, `pagesTreeLabel`, `pagesParentLabel`) dienten ausschließlich der
abgelösten Darstellung.

**Begründung**

- Die native Liste zeigt Entwürfe, ungelistete und veröffentlichte Seiten
  gemeinsam mit Kirbys Statuspunkt – die Statusinformation geht also nicht
  verloren, sie ist nur nicht mehr in Abschnitte aufgeteilt.
- Das **Drag-Sortieren ist wieder da**: es war nur deaktiviert, weil die
  Abschnitte eine `query` nutzten.
- Die Hierarchie bleibt sichtbar, allerdings auf dem von Kirby vorgesehenen Weg:
  über die Section „Unterseiten" beim Öffnen einer Seite. Die flache, eingerückte
  Gesamtliste entfällt.

**Auswirkungen auf frühere Tickets**

- Ticket 001: Die Trennung in die Reiter bzw. Abschnitte Draft / Unlisted /
  Public entfällt. Der Status ist weiterhin pro Zeile erkennbar und über den
  Status-Dialog änderbar.
- Ticket 007: „Die Seitenhierarchie ist im Dashboard erkennbar" wird jetzt durch
  die Unterseiten-Section erfüllt statt durch die eingerückte Liste. Alles
  Übrige des Tickets – Anlegen von Unterseiten, Verschieben, URLs, zweistufige
  Navigation – ist unverändert.

Beides ist eine bewusste Entscheidung des Auftraggebers zugunsten der
Standardansicht.
