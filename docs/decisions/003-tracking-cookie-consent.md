# Decisions – Ticket 003 – Tracking & Cookie Consent

## Entscheidung: Dashboard-Werte über den `ready`-Callback in die Plugin-Optionen

**Kontext**

`zephir/kirby-cookieconsent` baut seine Laufzeitkonfiguration in
`Zephir\Cookieconsent\Configuration::get()` ausschließlich aus Kirby-Optionen
(`zephir.cookieconsent.*`) und liefert sie über die Route `/cookieconsent.js`
aus. Optionen werden normalerweise statisch in `config.php` gesetzt, die im
Dashboard gepflegten Werte stehen aber erst zur Verfügung, wenn der
Site-Content geladen ist.

**Entscheidung**

Ein `ready`-Callback in `site/config/config.php` liest die Dashboard-Felder und
gibt `categories`, `revision` und `disablePageInteraction` als Optionen zurück.
Kirby führt den Callback nach dem Laden der Plugins und des Site-Modells aus und
merged das Ergebnis per `array_replace_recursive` in die Optionen.

**Begründung**

- Das ist der einzige von Kirby vorgesehene Ort für Optionen, die vom Content
  abhängen (`App::optionsFromReadyCallback()`).
- Die Plugin-API bleibt vollständig unangetastet: das Plugin liest weiterhin nur
  seine Optionen, es wird weder die Route noch die `Configuration`-Klasse
  überschrieben oder dupliziert.
- Das Deaktivieren einer Kategorie erfolgt über den vom Plugin dokumentierten
  Weg (`'measurement' => false`), wodurch das Plugin auch die passende Sektion
  aus dem Präferenz-Dialog entfernt.

**Alternativen**

- Eigene Route `/cookieconsent.js` in `config.php` registrieren und die
  Konfiguration selbst erzeugen. Verworfen: Duplikat der Plugin-Logik, würde bei
  Plugin-Updates auseinanderlaufen.
- Optionen direkt in `config.php` hart setzen. Verworfen: dann wären die Werte
  nicht im Dashboard pflegbar.

**Auswirkungen**

Die Optionen müssen unter dem **flachen** Schlüssel `'zephir.cookieconsent'`
stehen. Eine verschachtelte Schreibweise (`'zephir' => ['cookieconsent' => …]`)
würde ins Leere laufen, weil Kirby Plugin-Optionen unter dem gepunkteten
Plugin-Namen ablegt und `A::get()` diesen Präfix bevorzugt.

---

## Entscheidung: Gemeinsame Consent-Logik als Site-Methods in einem Projekt-Plugin

**Kontext**

Sowohl der `ready`-Callback als auch die Frontend-Snippets müssen wissen, ob der
Consent aktiv ist und welche Kategorien freigeschaltet sind. Die Felder haben
außerdem eine „noch nie gespeichert"-Semantik: solange die Einstellungen nie
gespeichert wurden, sollen Consent und alle Kategorien aktiv sein, ein leeres
Checkbox-Feld nach dem Speichern bedeutet dagegen „keine Kategorie aktiv".

**Entscheidung**

Neues Projekt-Plugin `site/plugins/tracking/index.php` mit den Site-Methods
`consentIsEnabled()`, `consentActiveCategories()`, `consentAllows($category)`
und `trackingScriptsFor($position)`.

**Begründung**

- Die Unterscheidung „Feld nicht vorhanden" vs. „Feld leer" ist
  sicherheitsrelevant (sie entscheidet, ob Tracking ausgeliefert wird) und darf
  nicht an drei Stellen unabhängig implementiert werden.
- Site-Methods sind auch im `ready`-Callback verfügbar, weil Kirby Plugins
  (`extensionsFromPlugins()`) vor dem Callback lädt.
- Blueprint-`default`-Werte greifen nur im Panel-Formular, nicht beim Lesen aus
  dem Content – die Defaults müssen also zusätzlich im Code stehen.

**Alternativen**

- Logik in `config.php` und in den Snippets duplizieren. Verworfen, siehe oben.
- Erweiterung des vorhandenen Plugins `base-components`. Verworfen: das Plugin
  registriert UI-Snippets, Tracking gehört fachlich nicht hinein.

**Auswirkungen**

`trackingScriptsFor()` heißt bewusst nicht `trackingScripts()`: eine Site-Method
mit dem Namen eines Content-Feldes würde sich beim Lesen des Feldes selbst
aufrufen. Der Zugriff erfolgt deshalb über `$this->content()->get(…)`.

---

## Entscheidung: Bei deaktiviertem Cookie Consent wird kein Tracking ausgeliefert

**Kontext**

Das Ticket beschreibt nur das Verhalten bei *aktiviertem* Consent. Bei
deaktiviertem Consent wären sowohl „alles ungefiltert laden" als auch „nichts
laden" denkbar – mit sehr unterschiedlichen rechtlichen Folgen.

**Entscheidung**

Nach Rücksprache: Ist der Cookie Consent deaktiviert, werden weder Banner noch
CSS/JS des Plugins noch irgendein zustimmungspflichtiger Dienst oder zusätzliches
Script ausgegeben. Umgesetzt in `$site->consentAllows()`, das ohne aktiven
Consent für jede Kategorie `false` liefert.

**Begründung**

Der DSGVO-Abschnitt des Tickets fordert unbedingt, dass nicht notwendige
Tracking-Technologien nicht beim initialen Seitenaufruf ausgeführt werden. Ohne
Banner gibt es keine Möglichkeit, eine Zustimmung einzuholen – ungefiltertes
Laden wäre damit nicht regelkonform.

**Alternativen**

Ungefiltertes Laden (externes CMP) oder eine Mischform, bei der nur funktionale
Skripte ohne Banner laufen. Beide vom Auftraggeber verworfen.

**Auswirkungen**

Der Schalter „Cookie Consent aktiv" wirkt faktisch als Hauptschalter für Banner
**und** Tracking. Soll später ein externes CMP eingebunden werden, muss diese
Entscheidung neu bewertet werden.

---

## Entscheidung: Blockieren ausschließlich über `type="text/plain" data-category`

**Kontext**

Das Ticket verlangt, dass externe Ressourcen vor der Zustimmung gar nicht erst
geladen werden – ein nachträgliches Deaktivieren reicht nicht.

**Entscheidung**

Alle Tracking-Scripts werden mit `type="text/plain"` und `data-category="…"`
ausgegeben. Das ist der Standardmechanismus von vanilla-cookieconsent v3, das
vom Plugin gebündelt wird.

**Begründung**

Browser parsen `text/plain`-Scripts nicht und fordern deren `src` nicht an. Erst
wenn die Library nach erteilter Zustimmung den `type` umschreibt und das Element
neu einfügt, wird geladen und ausgeführt. Damit sind „nicht vorher laden",
„Ablehnung berücksichtigen" und „Widerruf für zukünftige Aufrufe" ohne eigenen
Code erfüllt.

**Alternativen**

Scripts serverseitig erst nach gesetztem Consent-Cookie ausliefern. Verworfen:
würde eine eigene, parallele Consent-Auswertung bedeuten – vom Ticket
ausdrücklich ausgeschlossen.

**Auswirkungen**

Bei Google Tag Manager und Facebook Pixel wird der übliche
`<noscript>`-Fallback **bewusst weggelassen**: ein `<iframe>` bzw. Zählpixel im
`<noscript>` lässt sich technisch nicht an eine Zustimmung binden und würde ohne
Consent laden. Für zusätzliche Scripts weist der Hilfetext im Blueprint auf
denselben Punkt hin.

---

## Entscheidung: Google Consent Mode über die Events der Library statt über einen zweiten `run()`-Aufruf

**Kontext**

Das bestehende `layout/footer.php` rief `CookieConsent.run({...})` ein zweites
Mal mit eigenen Callbacks auf, obwohl das Plugin die Library bereits über
`/cookieconsent.js` startet. Das ist genau die vom Ticket untersagte parallele
Consent-Lösung und hätte die Dashboard-Konfiguration überschrieben.

**Entscheidung**

Der zweite `run()`-Aufruf wurde entfernt. Der Abgleich mit Google Consent Mode
läuft über die von der Library ausgelösten Events `cc:onConsent` und
`cc:onChange`.

**Begründung**

- Es bleibt bei genau einem `run()`-Aufruf mit der Konfiguration aus dem
  Dashboard.
- Die Events decken Erstzustimmung, spätere Änderung und Widerruf gleichermaßen
  ab und sind vom Plugin-README als offizieller Weg benannt.
- Der `gtag('consent','default', …)`-Block bleibt ungeblockt im `<head>`, weil er
  weder Cookies setzt noch externe Ressourcen lädt – er sorgt dafür, dass Google
  von Beginn an ein „denied" kennt.

**Alternativen**

Callbacks über die `translations`-/Options-Struktur des Plugins injizieren. Nicht
möglich: das Plugin gibt keine Callbacks an die Library weiter.

**Auswirkungen**

Der Consent-Mode-Block wird nur ausgegeben, wenn GA4 oder GTM konfiguriert und
die Kategorie „Analyse & Messung" aktiv ist.

---

## Entscheidung: Zusätzliche Scripts akzeptieren komplette Anbieter-Snippets

**Kontext**

Redakteure fügen üblicherweise den kompletten Code des Anbieters ein, oft
inklusive mehrerer `<script>`-Tags. Ein Feld, das nur reines JavaScript
akzeptiert, würde in der Praxis falsch befüllt.

**Entscheidung**

`snippets/tracking/script.php` erkennt, ob der eingegebene Code `<script`
enthält. Falls ja, wird jedem noch nicht geblockten `<script>`-Tag
`type="text/plain"` und `data-category` hinzugefügt; falls nein, wird der Code in
ein einzelnes geblocktes `<script>`-Tag verpackt.

**Begründung**

Deckt beide üblichen Eingabeformen ab, ohne dass der Redakteur den Code
umbauen muss. Der Regex fügt nur Attribute vor bestehende ein und verändert den
Code des Anbieters ansonsten nicht.

**Alternativen**

- Nur reines JavaScript zulassen. Verworfen: die meisten Anbieter liefern
  komplette Tags.
- Parsen über `DOMDocument`. Verworfen: würde Fragmente umschreiben und
  Formatierung zerstören.

**Auswirkungen und Einschränkung**

Nur `<script>`-Tags werden zustimmungspflichtig gemacht. `<noscript>`-Blöcke,
`<img>`-Zählpixel oder `<iframe>` im eingefügten Code werden **nicht** geblockt –
darauf weist der Hilfetext des Feldes hin. Das Feld erlaubt außerdem
naturgemäß beliebiges JavaScript im Frontend; es sollte nur Redakteuren mit
entsprechendem Vertrauen zugänglich sein.

---

## Entscheidung: IDs auf einen sicheren Zeichensatz reduzieren

**Kontext**

GA4-, GTM- und Pixel-IDs werden in JavaScript-String-Literale und in eine URL
eingesetzt. HTML-Escaping ist im JavaScript-Kontext nicht die korrekte
Maßnahme.

**Entscheidung**

Die IDs werden vor der Ausgabe auf `[A-Za-z0-9_-]` reduziert.

**Begründung**

Alle drei Anbieter verwenden ausschließlich diese Zeichen. Damit ist ein
Ausbrechen aus dem String-Literal ausgeschlossen, ohne dass gültige IDs
verändert werden.

**Alternativen**

`esc()` mit HTML-Kontext. Verworfen: schützt im JS-Kontext nicht zuverlässig und
würde gültige Zeichen verfälschen.

**Auswirkungen**

Keine – Fehleingaben werden still bereinigt, statt fehlerhaften Code zu erzeugen.

---

## Weitere Anpassungen

- **Panel-Sprache/Consent-Sprache:** `zephir.cookieconsent.language.locale` wurde
  auf `de` gesetzt. Ohne diese Option nutzt das Plugin in einer
  Einsprach-Installation seine englischen Texte.
- **`site/snippets/analytics/ga.php` entfernt:** der Snippet war nirgends
  eingebunden und enthielt eine hart kodierte Beispiel-ID (`G-XXXXXXXXXX`). Sein
  Inhalt wird durch `snippets/tracking/head.php` dynamisch erzeugt.
- **Doppelter `snippet('cookieconsentCss')`-Aufruf** in `layout/header.php`
  wurde im Zuge der Umstellung entfernt (der Aufruf ist jetzt an
  `consentIsEnabled()` gebunden).
- **`<html lang="en">`** bleibt unverändert – Sprache/`og:locale` ist Gegenstand
  von Ticket 004.
