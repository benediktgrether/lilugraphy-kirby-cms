# Decisions – Ticket 002 – Einstellungen

## Entscheidung: Einstellungen als vierter Tab des Dashboards, gespeichert im Site-Content

**Kontext**

Die allgemeinen Einstellungen müssen seitenweit verfügbar sein und an einem Ort
gepflegt werden.

**Entscheidung**

Neuer Tab `settings` in `site/blueprints/site.yml`, ausgelagert nach
`site/blueprints/tabs/settings.yml`. Alle Werte liegen als Felder des
Site-Modells in `content/site.txt`.

**Begründung**

- Setzt die in Ticket 001 getroffene Grundentscheidung fort (Dashboard =
  Site-View), gleiches Datei-Pattern wie die Statusreiter.
- Site-Content ist in jedem Template ohne Query verfügbar (`$site->companyName()`),
  auch auf Seiten, die keine eigenen Controller haben.
- Speichern, Validierung und Fehlerdarstellung übernimmt das Panel-Formular;
  nach dem Speichern liest das Frontend direkt die neuen Werte (kein Cache aktiv).

**Alternativen**

Eine Content-Page „Einstellungen". Verworfen: erzeugt eine öffentlich
erreichbare URL und erfordert überall `site.find(...)`-Queries.

**Auswirkungen**

Ticket 004 kann die Werte über `$site->…` direkt für SEO- und strukturierte
Daten wiederverwenden, ohne sie erneut zu pflegen.

---

## Entscheidung: `companyName` als eigenes Feld statt Wiederverwendung des Site-Titels

**Kontext**

Kirby besitzt bereits einen Site-Titel (`$site->title()`), der bisher in Header,
Footer und `<title>` verwendet wurde. Es war zu klären, ob „Firmenname" auf
dieses Feld abgebildet oder ein eigenes Feld angelegt wird.

**Entscheidung**

Eigenes Feld `companyName`. Header und Footer zeigen
`companyName` mit Fallback auf `$site->title()`.

**Begründung**

Ticket 004 unterscheidet ausdrücklich zwischen „Website-Name" (SEO-Metadaten,
Standardwert = Firmenname) und dem Firmennamen aus den allgemeinen
Einstellungen. Ein Zusammenlegen würde diese Trennung vorwegnehmen und die
Wahlfreiheit in Ticket 004 nehmen. Der Fallback verhindert gleichzeitig, dass
eine noch nicht befüllte Installation eine leere Kopfzeile zeigt.

**Alternativen**

- Firmenname = `site.title` mit umbenanntem Label. Verworfen, siehe oben.
- Zusätzlich den Site-Titel im Einstellungen-Tab pflegbar machen. Verworfen:
  gehört fachlich zu Ticket 004, sonst entstehen zwei ähnliche Titel-Felder
  ohne erklärte Rollenverteilung.

**Auswirkungen**

Ticket 004 legt `Website-Name` als eigenes SEO-Feld an und verwendet
`companyName` als dessen Standardwert. Der `<title>`-Tag bleibt vorerst
unverändert auf `$site->title()` und wird in Ticket 004 abgelöst.

---

## Entscheidung: Adresse als strukturierte Einzelfelder

**Kontext**

Das Ticket nennt nur „Adresse". Möglich wären ein Freitextfeld oder mehrere
Einzelfelder.

**Entscheidung**

Vier Felder: `companyStreet`, `companyZip`, `companyCity`, `companyCountry`.

**Begründung**

Ticket 004 verlangt die Repräsentation des Unternehmens für Suchmaschinen über
strukturierte Daten. `PostalAddress` in schema.org benötigt `streetAddress`,
`postalCode` und `addressLocality` getrennt. Aus einem Freitextfeld ließe sich
das nur unzuverlässig parsen. Für die Ausgabe im Footer lassen sich die Teile
problemlos wieder zusammensetzen.

**Alternativen**

Ein `textarea`-Feld „Adresse". Verworfen: für strukturierte Daten unbrauchbar,
nachträgliche Migration wäre nötig.

**Auswirkungen**

Ticket 004 kann die Adressfelder ohne Datenmigration für strukturierte Daten
nutzen. Leere Adressteile werden im Footer einzeln ausgeblendet.

---

## Entscheidung: Logo und Favicon als Site-Files mit eigenen Datei-Blueprints

**Kontext**

Beide Dateien müssen hochgeladen, ausgetauscht und entfernt werden können. Das
Projekt kennt bereits das Pattern `fields/components/image.yml` mit
`query: site.find("shared-media").files`.

**Entscheidung**

Logo und Favicon werden als **Files des Site-Modells** gespeichert (also direkt
in `content/`), über je ein `files`-Feld mit `multiple: false`. Die Uploads
laufen über die neuen Datei-Blueprints `site/blueprints/files/logo.yml` und
`favicon.yml` (`uploads: logo` bzw. `uploads: favicon`), die Auswahl ist per
`query: site.files.template("…")` auf den jeweiligen Typ begrenzt.

**Begründung**

- Das `shared-media`-Pattern hängt an einer Content-Page, die im Repository
  aktuell gar nicht existiert; globale Branding-Assets sollten nicht von einer
  Inhaltsseite abhängen.
- Die Datei-Blueprints erlauben typgerechte `accept`-Regeln (Favicon zusätzlich
  ICO, Logo zusätzlich JPEG/WebP) und trennen die beiden Auswahllisten
  sauber voneinander.
- Der Alt-Text des Logos wird im Datei-Blueprint gepflegt und wandert damit
  automatisch mit der Datei.

**Alternativen**

- Logo/Favicon in `shared-media` ablegen. Verworfen, siehe oben.
- Ein einzelnes Feld ohne Datei-Blueprint. Verworfen: keine Typprüfung, beide
  Bilder erscheinen in beiden Auswahldialogen.

**Auswirkungen**

„Entfernen" im Einstellungen-Tab löst die **Verknüpfung**, die Datei selbst
bleibt in den Site-Files und kann dort gelöscht werden – das entspricht Kirbys
Standardverhalten und erlaubt das Zurücknehmen eines versehentlichen Entfernens.
Ticket 004 kann das Logo über `$site->logo()->toFile()` für strukturierte Daten
verwenden.

---

## Entscheidung: Footer-Navigation als `structure`-Feld mit Kirbys `link`-Feld

**Kontext**

Footer-Links müssen hinzugefügt, bearbeitet, entfernt und umsortiert werden
können. Im Projekt existiert bereits `fields/components/linkObject.yml`
(`type: object` mit `link`, `linkText`, `target`, `classnames`).

**Entscheidung**

Eigenes `structure`-Feld `footerNavigation` mit den Feldern `label`, `link`
(Kirbys `link`-Feldtyp) und `target`. `linkObject.yml` wird **nicht**
wiederverwendet.

**Begründung**

- `structure` liefert Hinzufügen, Bearbeiten, Löschen und Drag-Sortierung
  vollständig nativ – alle vier Anforderungen ohne eigenen Code.
- `linkObject` ist ein `object`-Feld (genau ein Link) und trägt mit
  `classnames` ein Presentation-Detail, das in einer redaktionellen
  Footer-Navigation nichts zu suchen hat. Ein `object`-Blueprint lässt sich
  außerdem nicht als Feldgruppe in ein `structure`-Feld hineinziehen.
- Kirbys `link`-Feld deckt Seite, externe URL, E-Mail, Telefon, Datei und Anker
  ab; `Field::toUrl()` löst dabei auch `page://`-Permalinks auf, sodass
  interne Links beim Verschieben oder Umbenennen von Seiten gültig bleiben.

**Alternativen**

- `pages`-Feld (nur interne Seiten). Verworfen: Impressum-/Datenschutz-Links
  können extern liegen, E-Mail-/Telefon-Links wären unmöglich.
- `linkObject` erweitern. Verworfen: würde ein an anderer Stelle genutztes
  Blueprint für einen Sonderfall umbauen.

**Auswirkungen**

Links ohne auflösbares Ziel (z. B. gelöschte Seite) werden im Footer
übersprungen statt als toter Link ausgegeben.

---

## Entscheidung: Favicon-Ausgabe als eigener Snippet mit typabhängigen Varianten

**Kontext**

Das hochgeladene Favicon kann SVG, PNG oder ICO sein. Kirbys Thumb-Generierung
(GD) funktioniert nur bei Rasterbildern.

**Entscheidung**

Neuer Snippet `site/snippets/layout/favicon.php`, eingebunden im `<head>` von
`layout/header.php`. SVG und ICO werden unverändert verlinkt, Rasterbilder
werden zu 32×32, 192×192 und einem 180×180-Apple-Touch-Icon skaliert.

**Begründung**

Ein `resize()` auf einer SVG-Datei würde einen Fehler auslösen. Der Snippet
kapselt diese Fallunterscheidung und hält den `<head>` lesbar – dort kommen in
Ticket 004 weitere Meta-Ausgaben hinzu.

**Alternativen**

Alles inline im Header-Snippet. Verworfen: der `<head>` wächst in Ticket 003 und
004 ohnehin stark.

**Auswirkungen**

Ticket 004 kann die gleiche Struktur (eigener Snippet pro Head-Bereich)
fortsetzen.

---

## Bewusste Abgrenzungen

- `layout/header.php` enthält einen doppelten Aufruf von `snippet('cookieconsentCss')`
  sowie hart kodierte Google-Analytics-IDs (`G-XXXXXXXXXX`) und `<html lang="en">`.
  Das wurde **nicht** angefasst, da Tracking/Cookie-Consent Gegenstand von
  Ticket 003 und `og:locale`/Sprache Gegenstand von Ticket 004 sind.
- Der `<title>`-Tag verwendet weiterhin `$site->title()`; die Titel-Logik ist
  Gegenstand von Ticket 004.
