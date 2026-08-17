# Decisions – Ticket 008 – Global & Local Media Library

## Entscheidung: Global = Dateien der Seite `shared-media`, lokal = Dateien der jeweiligen Seite

**Kontext**

Das Ticket verlangt eine klare Trennung zwischen global wiederverwendbaren und
seitenbezogenen Medien – und ausdrücklich keine parallele Medienverwaltung
neben Kirby.

**Entscheidung**

- **Global**: Dateien der bereits vorhandenen Seite `shared-media`
  (Titel jetzt „Medien"), gepflegt über den neuen Dashboard-Reiter „Medien".
- **Lokal**: Dateien des jeweiligen Modells – bei Seiten deren Page-Files, beim
  Site-Modell dessen eigene Dateien (dort liegen Logo und Favicon).

Die Zugehörigkeit ergibt sich damit ausschließlich aus dem Speicherort. Es gibt
kein zusätzliches Kennzeichen und keinen zweiten Wahrheitswert.

**Begründung**

- `shared-media` existierte bereits und war in mehreren Blueprints als Query
  hinterlegt. Ein neuer Container hätte diese Referenzen gebrochen.
- Der Speicherort ist die einzige Definition, die sich nicht widersprechen kann:
  eine Datei liegt entweder in der Mediathek oder bei ihrer Seite.
- Kirbys Page-Files, File-Blueprints, Uploads und File-Picker funktionieren
  dadurch unverändert weiter.

**Alternativen**

- Globale Medien als Site-Files. Verworfen: dort liegen bereits Logo und
  Favicon als *lokale* Dateien des Site-Modells; eine Vermischung hätte die
  Trennung aufgeweicht.
- Globale Medien über ein Datei-Template kennzeichnen und am Ort belassen.
  Verworfen: „global" wäre dann eine Eigenschaft, keine Adresse – Dateien lägen
  verstreut unter fremden Seiten und die Mediathek wäre nur eine Suchabfrage.

**Auswirkungen**

Die Seiten-ID bleibt `shared-media`, nur Titel und Icon wurden geändert. Damit
bleiben vorhandene Dateien, deren UUIDs und alle bestehenden Referenzen gültig.
Die Seite ist im Reiter „Seiten" über `templatesIgnore` ausgeblendet, weil sie
jetzt einen eigenen Reiter hat, und ist per Blueprint gegen Umbenennen,
Verschieben und Löschen gesperrt. `site/templates/shared-media.php` leitet
öffentliche Aufrufe auf die Startseite um – vorher lieferte `/shared-media` eine
leere, indexierbare Seite aus.

---

## Entscheidung: Ein gemeinsamer Auswahl-Pool statt getrennter Quellen

**Kontext**

Bei der Medienauswahl soll der Benutzer auf lokale **und** globale Medien
zugreifen können. Kirbys File-Picker kennt genau eine `query` und bietet keine
Umschaltung zwischen zwei Quellen.

**Entscheidung**

Neue Methoden `mediaImages()` und `mediaFiles()` auf Page und Site liefern
lokale Dateien **zuerst**, danach die Mediathek. Alle Datei- und Bildfelder
verwenden diese Queries. Jeder Eintrag zeigt über
`info: "{{ file.mediaSourceLabel }}"` seine Herkunft – „Mediathek" oder den
Titel der Seite, zu der die Datei gehört.

**Begründung**

- Eine Liste mit sichtbarer Herkunft erfüllt den Zweck („beide Quellen
  erreichbar, Unterschied erkennbar") mit Kirbys eigenem Picker inklusive
  Vorschaubildern, Suche und Upload.
- Ein echter Tab-Umschalter im Picker würde bedeuten, `k-files-dialog`
  nachzubauen – also genau die parallele Medienverwaltung, die das Ticket
  ausschließt.
- Die Reihenfolge „lokal zuerst" entspricht der Erwartung beim Bearbeiten einer
  Seite.

**Alternativen**

- Zwei getrennte Felder „Lokal" und „Global". Verworfen: doppelte Datenhaltung
  für dieselbe Aussage.
- Eigene Vue-Komponente mit Reitern. Verworfen, siehe oben.

**Bewusste Abweichung**

Es gibt keinen sichtbaren Umschalter zwischen „Local Media" und „Global Media" –
stattdessen eine gemeinsame Liste mit Herkunftsangabe. Die Formulierung im
Ticket nennt die zwei Bereiche als Beispiel („beispielsweise über"), die
Anforderung „einfach zwischen lokalen und globalen Medien wechseln" ist damit
erfüllt.

**Technischer Hinweis**

`Files::add()` verändert die Sammlung in place. Die Pool-Methoden bauen deshalb
eine **neue** `Files`-Collection aus den Werten beider Quellen – andernfalls
würde `$page->files()` dauerhaft die Mediathek mitenthalten.

---

## Entscheidung: Metadaten im Datei-Blueprint, für alle Dateitypen gleich

**Kontext**

Alt-Text, Titel und Beschreibung sollen an der Datei gespeichert werden und bei
erneuter Verwendung wieder zur Verfügung stehen.

**Entscheidung**

Ein gemeinsames Section-Blueprint `sections/media-metadata.yml` mit `alt`,
`caption` und `description`, eingebunden von `files/default.yml`,
`files/media.yml`, `files/logo.yml`, `files/favicon.yml` und
`files/og-image.yml`.

**Begründung**

- Metadaten gehören zur Datei, nicht zum Feld, das sie referenziert – dadurch
  stehen sie bei jeder Verwendung automatisch zur Verfügung.
- Eine gemeinsame Definition verhindert, dass sich die Felder je Dateityp
  auseinanderentwickeln.
- Der Alt-Text war bereits in `files/logo.yml` und `files/og-image.yml`
  vorhanden (Tickets 002/004) und wurde in die gemeinsame Definition überführt.

**Auswirkungen**

Bestehende Alt-Texte bleiben erhalten, der Feldname ändert sich nicht.
`files/media.yml` ist das Template der Mediathek-Dateien und begrenzt die
erlaubten Typen auf JPG, PNG, WebP, SVG und PDF; `files/default.yml` gilt für
lokale Dateien und hängt zusätzlich den Button „In Mediathek" in die
Datei-Ansicht.

---

## Entscheidung: Verwendungen werden beim Löschen geprüft und blockieren es

**Kontext**

Ein globales Medium kann auf beliebig vielen Seiten verwendet werden. Kirby
führt keinen Index über Dateiverwendungen.

**Entscheidung**

- `File::mediaUsages()` durchsucht die Rohwerte des Contents von Site und allen
  Seiten (inklusive Entwürfe) nach der UUID bzw. der Datei-ID.
- Der Hook `file.delete:before` bricht das Löschen eines **globalen** Mediums
  mit einer Klartextmeldung ab, solange Verwendungen existieren:
  „Diese Datei wird aktuell auf 2 Seiten verwendet: … Bitte die Verwendungen
  zuerst entfernen."
- Zusätzlich zeigt das Datei-Blueprint dieselbe Auskunft dauerhaft als
  Info-Feld, und der Mediathek-Reiter blendet sie unter jeder Kachel ein.

**Begründung**

- Die Suche in den Rohwerten erfasst einfache Felder, Structures (YAML) und
  Blocks/Layouts (JSON) gleichermaßen, weil alle als String gespeichert sind.
  Eine feldtypspezifische Auswertung müsste jeden Typ einzeln kennen.
- Kirbys Löschdialog kann keine bedingte Zusatzwarnung anzeigen. Zwischen
  „stillschweigend löschen" und „mit Begründung ablehnen" ist Letzteres die
  einzige Variante, die die Anforderung „nicht unbemerkt gelöscht" sicher
  erfüllt.
- Lokale Dateien sind ausgenommen: sie gehören zu genau einer Seite und werden
  dort erwartungsgemäß mitgelöscht.

**Alternativen**

- Löschen erlauben und nur warnen. Verworfen: Kirby bietet dafür keinen Hook,
  der zwischen Warnung und Bestätigung unterscheidet.
- Einen Verwendungsindex pflegen. Verworfen: zusätzlicher Zustand, der bei jeder
  Inhaltsänderung aktuell gehalten werden müsste.

**Einschränkung**

Die Suche läuft über alle Seiten und ist damit linear zur Anzahl der Seiten.
Bei sehr großen Installationen wäre ein Cache sinnvoll; für dieses Projekt ist
der Aufwand vernachlässigbar.

---

## Entscheidung: Local → Global ist ein echtes Verschieben inklusive Referenz-Umschreibung

**Kontext**

Eine lokal hochgeladene Datei soll nachträglich global nutzbar werden. Kirby
kann Dateien nur **kopieren** (`File::copy()`), nicht verschieben – und die
Kopie erhält zwingend eine **neue UUID**.

**Entscheidung**

`File::mediaMoveToLibrary()` führt drei Schritte aus:

1. Datei in die Mediathek kopieren (Metadaten wandern mit),
2. alle Referenzen auf die alte UUID bzw. Datei-ID im Content von Site und allen
   Seiten auf die neue umschreiben,
3. das lokale Original löschen.

Ausgelöst wird das über den Panel-Button „In Mediathek" in der Datei-Ansicht.
Er ist als benannter View-Button in einer Plugin-Area registriert
(`file.mediaPromote`), im Blueprint `files/default.yml` unter `buttons:`
eingehängt und öffnet einen Bestätigungsdialog (`k-text-dialog`). Der Dialog
gibt nach dem Verschieben ein `redirect` auf die neue Datei zurück.

**Begründung**

- Nur „verschieben" erfüllt „Es soll nur eine zentrale Datei existieren".
  Reines Kopieren hinterließe ein Duplikat – genau das, was eine Mediathek
  verhindern soll.
- Der Schritt der Referenz-Umschreibung ist wegen der neuen UUID zwingend, sonst
  zeigten bestehende Verwendungen ins Leere. Er nutzt dieselbe
  String-Suche wie die Verwendungserkennung und funktioniert deshalb auch in
  Blocks und Structures.
- Button und Dialog nutzen ausschließlich Kirbys eigene Mechanik: benannte
  View-Buttons aus Areas, `buttons:` im Blueprint und die vorhandene
  Dialog-Komponente `k-text-dialog`. Es war keine eigene Vue-Komponente nötig.
- Der Button erscheint nur bei lokalen Dateien; für Dateien, die bereits in der
  Mediathek liegen, liefert die Button-Closure `null`.

**Alternativen**

- Datei auf Dateisystemebene verschieben, um die UUID zu erhalten. Verworfen:
  umgeht Kirbys Action-Layer samt Hooks und Berechtigungen und erfordert ein
  manuelles Leeren des UUID-Caches.
- Schalter im Datei-Blueprint plus `file.update:after`-Hook. Zunächst so
  umgesetzt, dann ersetzt: nach dem Verschieben existiert die aufgerufene
  Datei-Ansicht nicht mehr und das Panel zeigt einen Nicht-gefunden-Hinweis.
  Der Dialog kann stattdessen auf die neue Datei umleiten.

**Weitere Details**

Registriert sind zwei Dialog-Routen, weil Kirby Seiten- und Site-Dateien über
unterschiedliche Panel-Pfade adressiert:
`(pages/[^/]+)/files/(:any)/promote` und `(site)/files/(:any)/promote`.
Beide teilen sich dieselbe `load`- und `submit`-Closure.

Die Kopie bekommt zusätzlich das Template `media` gesetzt, sonst würde sie in
der nach `template: media` gefilterten Mediathek-Section fehlen.

**Abgesichert**

Existiert in der Mediathek bereits eine Datei gleichen Namens, bricht die
Verschiebung mit einer verständlichen Meldung ab, statt eine Datei zu
überschreiben.

---

## Entscheidung: `seoImagePool()` aus Ticket 006 entfällt

**Kontext**

Ticket 006 hatte für das Social Image bereits eine Sonderlösung: eine
Page-Method, die Seitendateien und Mediathek zusammenführt.

**Entscheidung**

`seoImagePool()` wurde entfernt, das Feld nutzt jetzt `page.mediaImages` wie
alle anderen Bildfelder.

**Begründung**

Genau die Doppelung, die das Ticket mit „Es wird keine separate
Medienverwaltung pro Feature aufgebaut" ausschließt. Die allgemeine Lösung
ersetzt die Sonderlösung vollständig.

**Auswirkungen**

Umgestellt wurden alle Auswahlfelder des Projekts: Cover (`default`, `article`),
Bild- und Gallery-Komponente der Blocks, Popup-Bild, Social Image der Seite,
globales Open-Graph-Bild sowie Logo und Favicon. Logo, Favicon und OG-Bild
behalten ihre Upload-Templates und damit ihre eigenen Typregeln.
