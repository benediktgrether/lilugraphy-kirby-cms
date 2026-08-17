# Decisions – Ticket 009 – Blog Article Components

## Entscheidung: Das bestehende Feld `text` wird zum Blocks-Feld – ohne Umbenennung und ohne Migrationsskript

**Kontext**

Der Artikelinhalt lag bisher als Writer-HTML im Feld `text`. Vor der Umstellung
war zu prüfen, ob dieses Feld bereits befüllt ist: Ein Artikel
(`blog/erster-artikel`) enthielt einen Absatz, der zweite war leer. Das
Content-Verzeichnis ist nicht versioniert (`.gitignore`), Produktionsinhalte
lassen sich also nicht vorab prüfen – die Lösung muss beliebige Writer-Inhalte
vertragen.

**Entscheidung**

Das Feld behält den Namen `text` und wechselt lediglich den Typ von `writer` auf
`blocks`. Es gibt kein Migrationsskript und keinen zweiten Feldnamen.

**Begründung**

Kirby konvertiert selbst: `Blocks::parse()` versucht zuerst, den Wert als JSON zu
lesen. Schlägt das fehl, läuft der Inhalt durch `Kirby\Parsley\Parsley` mit dem
Schema `Parsley\Schema\Blocks` und wird zu Blocks – Absätze zu `text`,
Überschriften zu `heading`, Listen zu Listen-HTML innerhalb eines `text`-Blocks,
`<blockquote>` zu `quote`, `<img>` zu `image`, YouTube-/Vimeo-`<iframe>` zu
`video`. Das passiert beim Lesen, also sowohl im Frontend als auch beim ersten
Öffnen im Panel; gespeichert wird die Block-Struktur beim nächsten Speichern.

Damit ist der Inhalt zu keinem Zeitpunkt weg – auch nicht, wenn der Redakteur
den Artikel nie wieder öffnet. Ein eigenes Migrationsskript müsste dieselbe
Konvertierung nachbauen und wäre zusätzlich auf einen Zeitpunkt angewiesen, an
dem es jemand ausführt.

**Alternativen**

- Neues Feld `blocks` anlegen und `text` als Fallback im Template behalten.
  Verworfen: zwei Wahrheitsquellen für denselben Inhalt, und das alte Feld wäre
  im Panel nicht mehr pflegbar, aber weiterhin im Content.
- Einmaliges Skript in `bin/`, das alle Artikel konvertiert und speichert.
  Verworfen: doppelte Logik zu Parsley, und ein vergessener Aufruf auf dem
  Zielsystem fällt erst auf, wenn Inhalte fehlen.

**Auswirkungen und Einschränkung**

Blocks, die Parsley erzeugt, können Typen haben, die nicht in der
Fieldset-Liste stehen (`heading`, `markdown`, `list`, `code`). Sie lassen sich
nicht neu hinzufügen, werden aber weiterhin angezeigt und gerendert – die
Ausgabe erfolgt über `$page->text()->toBlocks()`, das für unbekannte Typen auf
Kirbys Kern-Snippets zurückfällt. Diese Kern-Snippets bringen keinen Container
mit; solche Blöcke stehen also randlos, bis sie im Panel ersetzt werden. Für die
vorhandenen Inhalte tritt der Fall nicht ein (ein einzelner Absatz → ein
`text`-Block), er ist bewusst als sichtbarer Hinweis statt als stiller Verlust
gelöst.

**Geprüft**

`blog/erster-artikel` rendert nach der Umstellung denselben Absatz, jetzt als
`text`-Block innerhalb der Standard-Blocksektion.

---

## Entscheidung: Kirby Blocks statt eigenem Page Builder, vier Kernblöcke wiederverwendet

**Kontext**

Das Ticket verlangt Hinzufügen, Entfernen, Bearbeiten, Duplizieren und Sortieren
von Komponenten und schließt eine Eigenentwicklung aus, solange Kirby die
Funktion mitbringt.

**Entscheidung**

Das native `blocks`-Feld, konfiguriert über das gemeinsame Blueprint
`fields/components/content-blocks.yml`. Vor jedem eigenen Block wurde der
Kirby-Standardsatz (`code`, `gallery`, `heading`, `image`, `line`, `list`,
`markdown`, `quote`, `table`, `text`, `video`) geprüft:

| Komponente | Umsetzung |
| --- | --- |
| Text | Projektblock `text` (existierte bereits, überschreibt den Kernblock) |
| Bild | Projektblock `image` (existierte bereits) |
| Galerie | Projektblock `gallery` (existierte bereits) |
| Zitat | **neu**, überschreibt den Kernblock `quote` – Feldnamen `text`/`citation` beibehalten |
| Hinweis/Callout | **neu** (`callout`) – kein Kernblock transportiert eine Variante |
| CTA/Button | **neu** (`button`) – Ziel über Kirbys `link`-Feld |
| Trennlinie | Projektblock `divider` (existierte bereits) |
| Video | **neu**, überschreibt den Kernblock `video` – Feldname `url` beibehalten |

Sämtliche Interaktion – Reihenfolge, Duplizieren, Ein-/Ausblenden – kommt vom
Blocks-Feld. Es wurde dafür keine Zeile Code geschrieben.

**Begründung**

- Vier der acht Komponenten existierten bereits als Projektblöcke; sie neu zu
  bauen hätte den Page Builder aus Ticket 001 gespalten.
- Wo ein Kernblock passt (`quote`, `video`), übernimmt das Projekt-Blueprint
  dessen Feldnamen. Dadurch bleiben bereits gespeicherte Inhalte und – bei
  `quote` – die Panel-Vorschau des Kernblocks gültig.
- `callout` und `button` haben keine Entsprechung im Kern: die Variante des
  Callouts und die Unterscheidung „neuer Tab ja/nein" lassen sich in keinem
  Standardblock ablegen.

**Alternativen**

- Kernblöcke unverändert in die Fieldset-Liste aufnehmen, ohne Projekt-Blueprint.
  Verworfen: sie hätten weder den Reiter „Einstellungen" (Hintergrundfarbe,
  Anker-ID aus `tabs/block-settings`) noch die Container- und Abstandslogik der
  übrigen Blöcke.
- Layout-Feld statt Blocks-Feld. Verworfen: Spalten sind im Blogartikel nicht
  gefragt, das Layout-Feld bringt eine zweite Ebene, die niemand braucht.

**Auswirkungen**

`fields/components/content-blocks.yml` enthält bewusst nur Blöcke auf
Fließtext-Ebene. Sektionsblöcke (`hero`, `grid`, `cards`, `swiper`, `form`)
bleiben dem Page Builder vorbehalten. Wird der Inhaltsbereich später an anderer
Stelle gebraucht, genügt dort ein `extends: fields/components/content-blocks`.

---

## Entscheidung: Die Text-Komponente ist eine Textarea (Markdown), kein Writer

**Kontext**

Zunächst war das Textfeld des `text`-Blocks ein Writer mit
`headings: [2, 3, 4]`. Auf Wunsch des Auftraggebers wurde daraus eine
`textarea`: damit lässt sich ein kompletter Artikel in einem Feld schreiben,
statt Formatierungen über eine Toolbar zu klicken.

**Entscheidung**

`type: textarea`, `size: large`, Standard-Buttonleiste. Der Dateibutton nutzt
`files.query: page.mediaFiles` und damit dieselbe Quelle (lokal + Mediathek) wie
alle anderen Datei- und Bildfelder des Projekts.

**Begründung**

Markdown deckt alle vom Ticket geforderten Formatierungen ab – Absätze, fett,
kursiv, Links, Aufzählungen, nummerierte Listen und Überschriften – und ist
schneller zu tippen als eine Toolbar zu bedienen. Interne Links entstehen als
KirbyTag (`(link: page://uuid text: …)`) und werden von `kirbytext()` selbst
aufgelöst.

**Auswirkungen**

- **`permalinksToUrls()` musste aus `blocks/text.php` entfernt werden.** Die
  Methode parst den Rohwert als DOM – bei Markdown verschluckt sie dabei alles,
  was wie ein Tag aussieht. Gemessen: aus `Preis: 5 < 10 & Rabatt > 3` wurde
  `Preis: 5  3`, und ein `>`-Blockquote wurde zu einem normalen Absatz. Für den
  Writer war die Methode richtig (dort ist der Wert HTML), für die Textarea ist
  sie schädlich. In `blocks/callout.php` und `blocks/quote.php` bleibt sie
  deshalb stehen – die sind weiterhin Writer-Felder.
- **Die Heading-Beschränkung ist nur noch ein Hinweis.** Der Writer konnte
  `headings: [2, 3, 4]` erzwingen; die Textarea-Toolbar bietet fest H1–H3 an und
  `#` lässt sich ohnehin tippen. Der Hilfetext des Feldes weist darauf hin, dass
  die `H1` dem Artikeltitel gehört. Soll das hart erzwungen werden, müsste der
  `headlines`-Button über `window.panel.plugins.textareaButtons` in einem
  Panel-JS-Plugin ersetzt werden – dafür gibt es im Projekt bisher keine
  Infrastruktur.
- **Aus dem Writer migrierte Inhalte bleiben gültig.** Sie stehen als HTML im
  Feld; Markdown reicht Inline-HTML durch, `kirbytext()` gibt sie unverändert
  aus. Im Panel sieht der Redakteur dort allerdings die rohen Tags, bis er den
  Absatz neu schreibt.

---

## Entscheidung: Externe Videos laufen über denselben Blockiermechanismus wie das Tracking

**Kontext**

Ticket 003 legt fest, dass zustimmungspflichtige externe Ressourcen vor der
Zustimmung **gar nicht erst geladen** werden dürfen und dass dafür kein zweiter,
paralleler Consent-Weg entstehen soll. `vanilla-cookieconsent` v3 – gebündelt in
`zephir/kirby-cookieconsent` – blockt von Haus aus `<script>`-Tags, aber keine
`<iframe>`-Elemente.

**Entscheidung**

Der Player steht nicht als `<iframe>` im HTML. `snippets/blocks/video.php` gibt
einen Platzhalter aus und daneben ein geblocktes Script:

```html
<script type="text/plain" data-category="experience" data-service="YouTube">
  document.getElementById('video-…').innerHTML = "<iframe …>";
</script>
```

Das ist exakt der Mechanismus aus `snippets/tracking/script.php`. Der Browser
parst `text/plain`-Scripts nicht; erst wenn die Library nach erteilter Zustimmung
den Typ umschreibt und das Element neu einfügt, entsteht das `<iframe>` und wird
die Verbindung zum Anbieter aufgebaut.

**Begründung**

- Kein zweiter Consent-Pfad: die Entscheidung „darf geladen werden" trifft
  weiterhin ausschließlich die Library.
- Ein `<iframe>` mit ausgetauschtem `src` oder ein serverseitig gesetztes
  Consent-Cookie wären beides eigene Auswertungen – von Ticket 003 ausgeschlossen.
- `iframemanager` (die offizielle Zusatzbibliothek für Embeds) hätte eine zweite
  Abhängigkeit samt eigener Konfiguration bedeutet, für einen einzigen Blocktyp.

**Alternativen**

- `<template>` mit dem Player darin. Verworfen: dass Browser Inhalte eines
  `<template>` nicht laden, ist zwar spezifiziert, aber deutlich schwerer zu
  überprüfen als ein nicht ausgeführtes Script.
- Platzhalter-Button lädt das Video direkt per JavaScript. Verworfen: das würde
  den externen Inhalt laden, ohne die Zustimmung zu protokollieren – bei der
  nächsten Seite stünde der Besucher wieder vor dem Platzhalter.

**Weitere Details**

- Der Button „Video laden" ruft `CookieConsent.acceptCategory()` auf und gibt die
  **bereits erteilten** Kategorien mit. `acceptCategory()` ersetzt die Auswahl
  vollständig – ohne das Zusammenführen würde ein Klick auf „Video laden" andere
  Zustimmungen zurücknehmen.
- Der Handler steht einmal pro Dokument in `snippets/tracking/consent-embed.php`
  (Guard über eine Konstante) und arbeitet mit Event-Delegation, funktioniert
  also für beliebig viele Videos auf einer Seite.
- Zusätzlich gibt es „Cookie-Einstellungen öffnen" (`showPreferences()`), damit
  die Zustimmung nicht nur über den Sammelbutton erreichbar ist.
- YouTube-URLs werden auf `youtube-nocookie.com` umgeschrieben und mit `rel=0`
  ausgeliefert. `Html::youtube()` übernimmt den Host aus der Eingabe und kennt
  die nocookie-Variante sonst nur, wenn sie schon eingegeben wurde.

**Auswirkungen**

Ist der Cookie Consent im Dashboard deaktiviert oder die Kategorie „Erlebnis"
abgeschaltet, wird **kein** Einbettungscode ausgegeben – auch nicht als
geblocktes Script. Der Platzhalter zeigt dann einen Link zum Anbieter. Das ist
die konsequente Fortsetzung der Entscheidung „Bei deaktiviertem Cookie Consent
wird kein Tracking ausgeliefert" aus Ticket 003: ohne Banner gibt es keine
Möglichkeit, eine Zustimmung einzuholen.

Wie beim Tracking gilt: ein bereits geladenes Video verschwindet beim Widerruf
erst mit dem nächsten Seitenaufruf.

---

## Entscheidung: Bilder ziehen ihren Alt-Text aus den Datei-Metadaten, leer bleibt leer

**Kontext**

Ticket 008 speichert `alt`, `caption` und `description` an der Datei. Der
Bildblock hatte zusätzlich ein eigenes `alt`-Feld, die Galerie fiel bei fehlendem
Alt-Text auf den **Dateinamen** zurück.

**Entscheidung**

Reihenfolge im Bildblock: `alt` am Block → `alt` der Datei → leeres `alt`. Die
Galerie nutzt nur noch den Alt-Text der Datei, ebenfalls mit leerem `alt` als
Ende der Kette.

**Begründung**

Ein vorgelesenes „a punkt j p g" ist für Screenreader-Nutzer schlechter als gar
nichts: ein leeres `alt` markiert das Bild als dekorativ und wird übersprungen.
Das Block-Feld bleibt erhalten, weil derselbe Alt-Text je nach Kontext anders
lauten kann.

**Auswirkungen**

`blocks/image.yml` hat außerdem die Auswahlquelle gewechselt: von
`site.find("shared-media").files` (nur global) auf
`fields/components/image` und damit `page.mediaImages` – lokale Dateien zuerst,
danach die Mediathek. Ticket 008 hatte diese Umstellung für die Blocks bereits
beschrieben, `blocks/image.yml` war dabei übersehen worden.

---

## Entscheidung: Artikel und Stellen kennen nur „Entwurf" und „Ungelistet"

**Kontext**

Die Hauptnavigation aus Ticket 007 erzeugt sich vollständig aus der
Seitenstruktur und zeigt auf der zweiten Ebene `$item->children()->listed()`.
Jeder veröffentlichte Artikel und jede veröffentlichte Stelle landete damit
automatisch im Untermenü von „Blog" bzw. „Jobs" – bei einem wachsenden Blog
unbrauchbar.

**Entscheidung**

`blueprints/pages/article.yml` und `blueprints/pages/job.yml` entfernen den
Status „Veröffentlicht":

```yaml
status:
  draft: true
  unlisted:
    text: Öffentlich über die eigene URL erreichbar …
  listed: false
```

Die Übersichtsseiten holen ihre Einträge stattdessen selbst über
`children()`. Das gilt nur für diese beiden Vorlagen – normale Seiten
(`default.yml`) behalten alle drei Status und damit ihren Navigationseintrag.

**Begründung**

- Die Sichtbarkeit in der Navigation ist in Kirby eine Eigenschaft des Status,
  nicht ein separates Feld. Sie über den Status zu steuern kommt ohne
  zusätzlichen Schalter und ohne Sonderfall in der Navigation aus.
- „Ungelistet" heißt in Kirby *veröffentlicht, aber ohne Sortiernummer*: die
  Seiten sind öffentlich erreichbar und werden von Suchmaschinen indexiert
  (`seoRobots()` erzwingt `noindex` nur für Entwürfe). Für einen Blog ist genau
  das richtig.
- Eine Ausnahme in `navigation.php` (`if ($item->intendedTemplate() === 'blog')
  continue;`) wäre die Alternative gewesen – sie müsste bei jeder neuen
  Listen-Vorlage nachgezogen werden.

**Auswirkungen**

- `templates/blog.php` nutzt statt `listed()->flip()` jetzt
  `children()->template('article')->sortBy('date', 'desc')`. Ungelistete Seiten
  haben keine Sortiernummer, `flip()` hätte also keine definierte Reihenfolge
  mehr ergeben – die Reihenfolge kommt jetzt aus dem Datumsfeld. Die
  Panel-Section in `blog.yml` hat aus demselben Grund `sortBy: date desc`
  bekommen.
- `templates/recruiting.php`, `controllers/recruiting.php` und
  `snippets/recruiting/jobs-section.php` analog auf `children()->template('job')`.
- **Der Vorlagenfilter ist nicht kosmetisch:** unter `jobs` liegt die
  ungelistete Danke-Seite `jobs/success` (Vorlage `default`). Sie war bisher
  durch `listed()` ausgeschlossen und wäre ohne den Filter als vierte Stelle in
  der Jobliste und in `window.jobs` erschienen.
- Der Status-Text im Blueprint erklärt „Ungelistet" in Klartext. Das Label
  bleibt Kirbys Standard – ein umbenanntes „Veröffentlicht" wäre gegenüber dem
  Rest des Panels missverständlich.

**Geprüft**

Die Navigation der Startseite enthält nur noch Home, Blog, Jobs und
Komponentenübersicht – keinen Artikel und keine Stelle. Die Blog-Übersicht
zeigt beide Artikel, die Jobs-Seite alle drei Stellen ohne `success`, und die
Filter-Dropdowns führen unverändert Achern/Offenburg, Montage/Büro/Ausbildung
und Vollzeit/Ausbildung.

---

## Weitere Anpassungen

- **`prose-kirby` kann jetzt Fließtext.** Die Klasse setzte bisher nur
  `p + p { margin-top }`. Tailwinds Preflight entfernt Listenpunkte, Einzug und
  Heading-Größen – eine Aufzählung aus dem Writer wäre also ohne Punkte
  erschienen und `h3`/`h4` ohne jede Auszeichnung. Ergänzt wurden Listen,
  Überschriften (`h2`–`h4`), Links, `strong`/`em`, `code` sowie `break-words`,
  damit lange URLs die Textspalte nicht sprengen.
- **Überschriftenhierarchie:** Die optionale Block-Überschrift des Text-Blocks
  ist eine `h2`, die Callout-Überschrift eine `h3`. Die `H1` bleibt dem Seiten-
  bzw. Artikeltitel vorbehalten – im Fließtext siehe die Einschränkung oben.
- **`permalinksToUrls()` vor `kirbytext()`:** Der Writer speichert Links auf
  interne Seiten als `/@/page/<uuid>`. Ohne Auflösung läuft jeder interne Link
  über Kirbys Permalink-Route und damit über einen Redirect. Ergänzt in
  `blocks/callout.php` und `blocks/quote.php` – **nicht** in `blocks/text.php`,
  siehe oben.
- **`snippets/components/button.php` wird jetzt tatsächlich verwendet.** Der
  Snippet aus `base-components` war registriert, aber nirgends eingebunden. Er
  hat `target` und Escaping bekommen und rendert den neuen `button`-Block. Bei
  „neuer Tab" hängt er einen `sr-only`-Hinweis an – ein Tabwechsel ohne
  Ankündigung ist für Screenreader-Nutzer eine Barriere.
- **Galerie-Bildunterschriften auf Touch-Geräten:** Sie waren `opacity-0` und
  nur per Hover sichtbar, auf dem Smartphone also gar nicht. Jetzt stehen sie
  unterhalb von `md` dauerhaft.
- **`blocks/divider.php`** liegt jetzt im Standard-Container statt randlos über
  die volle Breite, damit die Trennlinie im Artikel zur Textspalte passt. Die
  Ausgabe ist ein `<hr>` statt eines `<div>` mit Rahmen.
- **`templates/article.php`** rendert den Teaser jetzt sichtbar unter dem Titel
  und nutzt für das Cover den Alt-Text der Datei statt des Seitentitels.
- **Eigene Dateien pro Artikel:** Der Article-Blueprint hat – analog zu
  `pages/default.yml` – eine `localMedia`-Section bekommen. Ohne sie ließen sich
  lokale Medien nur über den Upload aus dem File-Picker heraus verwalten.
