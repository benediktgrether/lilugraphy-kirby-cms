# Decisions – Ticket 209 – Navigation

## Entscheidung: Ein normalisiertes Array als einzige Schnittstelle zwischen beiden Modi

**Kontext**

Das Ticket verlangt zwei Navigationsmodi, verbietet aber ausdrücklich „eine
zweite komplett unabhängige Navigationsdarstellung" und will die bestehende
automatische Navigation aus Ticket 007 erhalten, nicht neu implementieren.

**Entscheidung**

Die Site-Method `navigationItems()` im neuen Plugin
`site/plugins/navigation/index.php` liefert in **beiden** Modi dieselbe
Struktur:

```php
[
    'label'    => string,
    'url'      => string|null,   // null = Gruppe, öffnet nur das Untermenü
    'target'   => bool,
    'isActive' => bool,          // genau diese Seite
    'isOpen'   => bool,          // diese Seite oder eine darunter
    'children' => array,         // gleiche Struktur, maximal eine Ebene tief
]
```

`snippets/layout/navigation.php` kennt die Modi nicht. Es gibt genau ein
Markup, ein CSS und einen Active-State-Mechanismus.

**Begründung**

- Die Fallunterscheidung liegt an genau einer Stelle – in der Methode, nicht im
  Template. Ein `if ($site->navigationIsCustom())` im Snippet hätte zwangsläufig
  zwei parallele Markup-Zweige erzeugt, die auseinanderlaufen.
- Die automatische Navigation ist unverändert die Logik aus Ticket 007
  (`$site->children()->listed()`, je Eintrag `$item->children()->listed()`, zwei
  Ebenen ohne Rekursion). Sie ist umgezogen, nicht neu geschrieben – inklusive
  der dort dokumentierten Eigenschaft, dass eine veröffentlichte Unterseite
  einer ausgeblendeten Elternseite nie auf die erste Ebene rutschen kann.
- `isActive`/`isOpen` bilden im Automatikmodus direkt Kirbys `$page->isActive()`
  und `$page->isOpen()` ab. Es entsteht keine zweite Definition von „aktiv".

**Alternativen**

- Zwei Snippets (`navigation-auto`, `navigation-custom`), im Header per `if`
  gewählt. Verworfen: genau die vom Ticket ausgeschlossene Doppeldarstellung.
- Custom-Einträge in eine `Pages`-Collection übersetzen und den bestehenden
  Snippet unverändert lassen. Nicht möglich: externe Links, Sprungmarken und
  Gruppen ohne Ziel sind keine Seiten.

**Geprüft**

Im Automatikmodus ist die Ausgabe Zeichen für Zeichen dieselbe wie vor dem
Ticket: Home (aktiv), Blog, Jobs, Komponentenübersicht mit Untermenü.

---

## Entscheidung: Modus und Menü als Felder des Site-Modells

**Kontext**

Zu speichern sind der Navigationsmodus und eine sortierbare, zweistufige
Menüstruktur.

**Entscheidung**

Zwei Content-Felder am Site-Modell, gepflegt im neuen Dashboard-Reiter „Menü"
(`site/blueprints/tabs/menu.yml`, eingehängt in `site.yml`):

- `navigationMode` – `radio` mit `auto` (Default) und `custom`
- `navigation` – `structure`, jeder Eintrag mit einer eigenen verschachtelten
  `structure` namens `children`

**Begründung**

- Beides sind globale Einstellungen der Website – dieselbe Ebene wie
  Firmendaten, Tracking und die bereits vorhandene Footer-Navigation.
- Das `structure`-Feld bringt Hinzufügen, Bearbeiten, Löschen, Duplizieren und
  Drag-Sortieren mit. Dafür war keine Zeile Code nötig.
- Die zweite Ebene entsteht durch die verschachtelte Structure. Die Zuordnung
  Kind → Elternteil ist damit strukturell eindeutig; es gibt kein
  `parent`-Feld, das auf einen anderen Eintrag zeigt und ungültig werden
  könnte. Die Reihenfolge ist je Ebene für sich sortierbar.
- Verschachtelte Structures funktionieren in Kirby 5 nativ – vorab geprüft, die
  Feld-Props lösen sauber auf (`children` → `type: structure` mit eigenen
  Feldern).

**Alternativen**

- Ein `blocks`-Feld mit je einem Fieldset pro Linktyp. Verworfen: Blocks können
  sich nicht verschachteln, die zweite Ebene bräuchte trotzdem eine Structure –
  dann lieber durchgehend Structures.
- Flache Structure mit einem `level`-Select (Ebene 1 / Child). Verworfen: die
  Zuordnung wäre nur über die Reihenfolge implizit und beim Umsortieren leicht
  zu zerstören.
- Eigene Seiten als Menüeinträge. Verworfen: würde die Seitenstruktur verändern,
  was das Ticket ausschließt.

**Auswirkungen**

Die Seitenstruktur bleibt unangetastet. Wird der Modus wieder auf „Automatisch"
gestellt, bleibt die gepflegte Liste erhalten und ist nur wirkungslos – darauf
weist ein Info-Feld im Reiter hin.

---

## Entscheidung: Kirbys Link-Feld ist zugleich die Typ-Auswahl

**Kontext**

Das Ticket nennt vier Linktypen – interne Seite, externer Link, Jump Link,
freier Link – und fordert, interne Seiten „nach Möglichkeit" als Referenz und
nicht als fest codierte URL zu speichern.

**Entscheidung**

Ein einziges `link`-Feld (`fields/navigation/link.yml`) mit den Optionen
`page`, `url`, `anchor`, `email`, `tel`, `custom`. Kein eigenes Typ-Select.

**Begründung**

- Das Link-Feld **ist** die Typ-Auswahl: es zeigt links ein Dropdown mit dem
  gewählten Typ und passt die Eingabe daran an. Ein zusätzliches `type`-Select
  plus fünf `when:`-Felder hätte dieselbe Sache ein zweites Mal modelliert.
- Bei „Seite" speichert es `page://<uuid>` – genau die geforderte Referenz. Die
  URL wird erst beim Rendern aufgelöst, ein späterer Slug-Wechsel bricht den
  Menüeintrag also nicht.
- Im Panel rendert Kirby für dieses Feld `k-link-field-preview`, das die
  referenzierte Seite mit Titel auflöst. Die Spalte „Ziel" der Structure-Tabelle
  zeigt damit lesbar, wohin ein Eintrag verweist.

**Alternativen**

- `type`-Select plus je ein Feld pro Typ. Verworfen, siehe oben – und die
  Structure-Tabelle bräuchte fünf Spalten, von denen vier immer leer sind.
- `pages`-Feld für interne Seiten und daneben ein `url`-Feld. Verworfen:
  zwei Felder für eine Aussage, und der Redakteur kann beide füllen.

---

## Entscheidung: Jump Links entstehen aus Ziel + separatem Anker-Feld

**Kontext**

Das Ticket verlangt beide Formen: `#kontakt` auf der aktuellen Seite **und**
`/leistungen#photovoltaik` auf einer ausgewählten Seite. Der `anchor`-Typ des
Link-Feldes kann nur die erste – er springt immer innerhalb der aktuellen Seite.

**Entscheidung**

Ein zusätzliches Textfeld `anchor` (ohne `#`) neben dem Link-Feld. Die Auflösung
in `navigationItems()`:

| Ziel | Anker | Ergebnis |
| --- | --- | --- |
| Seite | `kontakt` | `/leistungen#kontakt` |
| leer | `kontakt` | `#kontakt` (aktuelle Seite) |
| Seite | leer | `/leistungen` |
| leer | leer | Gruppe ohne Ziel |

Enthält das Ziel bereits ein `#`, wird der Anker nicht ein zweites Mal
angehängt.

**Begründung**

Ein Feld mehr statt einer Sonderbehandlung: Die Kombination „andere Seite +
Anker" ist in Kirbys Link-Feld schlicht nicht vorgesehen, und der Anker ist
fachlich auch eine eigene Angabe – er hängt an der Zielseite, nicht am Linktyp.
Der Hilfetext verweist auf die „Anker-ID" im Einstellungen-Reiter der Blöcke,
wo diese IDs vergeben werden.

**Bewusste Abweichung**

Für Jump Links gibt es keinen Active State. Das Ticket erlaubt das ausdrücklich.
Zeigt ein Jump Link auf die gerade geöffnete Seite, greift der normale
Seiten-Active-State – der Anker spielt dabei keine Rolle.

---

## Entscheidung: Kein Ziel bedeutet Gruppe – und Entwürfe werden nie verlinkt

**Kontext**

Zwei Anforderungen treffen sich an derselben Stelle: Menüpunkte ohne eigene
Zielseite sollen möglich sein, und Entwürfe dürfen „nicht unbeabsichtigt
öffentlich über eine Navigation verlinkt werden".

**Entscheidung**

`url === null` ist der Gruppen-Zustand. Er entsteht auf zwei Wegen:

1. Der Redakteur lässt Ziel und Anker leer.
2. Das Ziel zeigt auf einen **Entwurf** oder auf eine **gelöschte** Seite.

Ein Gruppen-Eintrag **ohne** Unterpunkte hat keine Funktion und entfällt
komplett. Mit Unterpunkten bleibt er stehen und öffnet nur das Untermenü.

**Begründung**

- Damit ist ein verlinkter Entwurf technisch unmöglich, statt nur unerwünscht –
  die Prüfung sitzt in der Auflösung, nicht in der Blueprint-Validierung, die
  ein später zurückgezogener Entwurf ohnehin nicht mehr erreichen würde.
- Ein Entwurfs-Eintrag *mit* Unterpunkten fällt nicht weg, weil sonst gültige
  Unterseiten mit verschwinden würden. Der Redakteur sieht den Eintrag im
  Frontend weiterhin, nur eben ohne Link.
- Ungelistete Seiten sind ausdrücklich erlaubt: die Custom Navigation wird von
  Hand gepflegt, eine Verlinkung ist dort eine bewusste Entscheidung. Genau
  dieser Fall wurde geprüft (ein ungelisteter Artikel als erster Menüpunkt).

**Auswirkungen für die Barrierefreiheit**

Ein Gruppen-Eintrag rendert als `<button type="button">`, nicht als `<span>`.
Das Untermenü öffnet per `:hover` **und** `:focus-within` – ein `<span>` wäre
nicht fokussierbar und das Untermenü per Tastatur unerreichbar.

Angeglichen werden muss dafür nur `cursor: pointer`; alles Weitere erledigt
Tailwinds Preflight – siehe die nächste Entscheidung.

Bewusst **kein** `aria-expanded`: Das Menü öffnet rein über CSS, es gibt keinen
Zustand, der das Attribut mitpflegen würde. Ein dauerhaftes `false` wäre bei
geöffnetem Menü schlicht falsch.

---

## Entscheidung: In `navigation.css` keine Eigenschaft setzen, die auch als Utility im Markup steht

**Kontext**

Der Gruppen-Button bekam zunächst einen vollständigen Reset:

```css
.site-nav__link { background: none; border: 0; font: inherit; color: inherit; cursor: pointer; }
```

Damit verlor der aktive Navigationspunkt seine Hervorhebung. Die Klassen
`font-semibold text-slate-900` standen weiterhin im HTML, wirkten aber nicht
mehr.

**Ursache**

`navigation.css` wird nach `app.css` geladen und steht in **keiner** `@layer`.
Tailwind legt seine Utilities dagegen in `@layer utilities` ab. Ungelayertes CSS
gewinnt in der Kaskade immer gegen gelayertes – unabhängig von der Spezifität.
`font: inherit` auf `.site-nav__link` schlug damit `.font-semibold`, und
`color: inherit` schlug `.text-slate-900`.

**Entscheidung**

Der Reset entfällt bis auf `cursor: pointer`, gesetzt auf
`button.site-nav__link`. Alles Übrige macht Tailwinds Preflight bereits selbst –
und zwar in `@layer base`, wo Utilities es korrekt überschreiben können:

```css
button,input,select,optgroup,textarea { font:inherit; color:inherit; background-color:#0000; … }
*,::after,::before,::backdrop { border:0 solid; margin:0; padding:0 }
```

`cursor: pointer` fehlt dort, weil Tailwind v4 es für Buttons nicht mehr setzt.

**Begründung**

Der eigene Reset hat Arbeit wiederholt, die Preflight schon macht – nur an der
falschen Stelle der Kaskade. Die Regel für diese Datei lautet deshalb: keine
Eigenschaft setzen, die im Markup auch als Utility-Klasse auf demselben Element
auftauchen kann. Ein entsprechender Warnhinweis steht jetzt am Dateianfang.

**Geprüft**

Aktiver Punkt auf `/blog` wieder fett; ein Gruppen-`<button>`, dessen Kind die
aktuelle Seite ist, ebenfalls – in Schriftart und -größe identisch zu den
`<a>`-Einträgen daneben.

---

## Entscheidung: Seitenreferenzen werden selbst aufgelöst, nicht über `toUrl()`

**Kontext**

Naheliegend wäre `$item->link()->toUrl()`. Kirbys URL-Komponente wirft bei einer
`page://`-Referenz auf eine nicht mehr existierende Seite jedoch eine
`NotFoundException`.

**Entscheidung**

`navigationItems()` prüft selbst auf das Präfix `page://`, löst über
`Uuid::for()->model()` auf und behandelt „nicht gefunden" wie „kein Ziel".
Alle übrigen Werte (`https://…`, `mailto:`, `tel:`, `#anker`, freie Eingaben)
stehen unverändert im `href`.

**Begründung**

Ein verwaister Menüeintrag – etwa nach dem Löschen einer Seite – darf die
gesamte Website nicht mit einer Exception lahmlegen. Die Navigation steht im
Header und damit auf jeder einzelnen Seite.

**Auswirkungen**

Für Seitenziele wird `$page->url()` verwendet. Damit ist auch der Punkt
„interne Links besitzen einen sinnvollen Active State" abgedeckt: Weil das
Seitenobjekt ohnehin aufgelöst wird, lassen sich `$current->is($page)` und
`$current->isDescendantOf($page)` direkt auswerten. Ein Vergleich über
URL-Strings wäre unzuverlässig.

---

## Entscheidung: `sticky` statt `fixed`, und ein Burger-Menü mit echtem Zustand

**Kontext**

Nachgereichte Anforderung: Die Navigation soll beim Scrollen oben stehen
bleiben, und unterhalb der Desktop-Breite soll ein Burger-Menü greifen. Bis
dahin wurde dort die komplette Navigation umbrochen in den Header geschüttet.

**Entscheidung**

- Der Header bekommt `sticky top-0 z-50` statt `fixed`.
- Ein Burger-Button klappt unterhalb von 48rem ein Panel auf, das absolut unter
  dem Header liegt. Gesteuert über `data-open` am `<nav>` und `aria-expanded`
  am Button, umgesetzt in `assets/js/modules/navigation.js`.

**Begründung**

- `sticky` bleibt im Textfluss. Bei `fixed` müsste der Seiteninhalt um die
  Headerhöhe nach unten geschoben werden – ein Wert, der sich mit jeder
  Logogröße ändert. Sichtbar verhalten sich beide identisch.
- Der Header ist dadurch zugleich der Containing Block für das Panel: `sticky`
  ist eine Positionierung, ein `position: absolute` darin bezieht sich also
  darauf. Es braucht keinen zusätzlichen Wrapper.
- Geschlossen steht das Panel auf `display: none`, nicht nur außerhalb des
  Bildes. Damit sind seine Links auch per Tabulator nicht erreichbar.
- Hier ist `aria-expanded` **pflegbar**, weil JavaScript den Zustand hält –
  anders als beim Desktop-Untermenü, das rein über CSS öffnet und deshalb
  bewusst ohne das Attribut auskommt.
- Der barrierefreie Name des Buttons bleibt konstant „Menü“; den Zustand trägt
  `aria-expanded`. Ein wechselndes Label würde zusätzlich zum Zustand angesagt.
- Escape schließt und gibt den Fokus an den Button zurück – er stünde sonst in
  einem ausgeblendeten Panel. Ein Klick auf einen Link schließt ebenfalls, was
  bei Sprungmarken nötig ist: die laden die Seite nicht neu, das Panel bliebe
  sonst über dem Sprungziel stehen.
- Beim Vergrößern auf Desktopbreite wird der Zustand zurückgesetzt, sonst wäre
  ein stehengebliebenes `data-open` beim nächsten Verkleinern wirksam. JS und
  CSS verwenden dieselbe Query `(max-width: 48rem)`, damit es keinen Bereich
  gibt, in dem beide Zustände gelten.

**Auswirkungen**

- Das Panel ist **deckend weiß**, nicht wie Header und Desktop-Dropdown mit
  90 % Weiß. Über die volle Breite blieben große Überschriften sonst durch die
  Fläche lesbar – im Test deutlich sichtbar.
- Das Desktop-Untermenü bleibt unverändert ohne JavaScript.

---

## Entscheidung: Auf Mobil klappt der Chevron das Untermenü auf – über ein eigenes Bedienelement

**Kontext**

Zunächst standen die Untermenüs im mobilen Panel dauerhaft offen. Nachgereichte
Anforderung: Sie sollen sich über den Chevron auf- und zuklappen lassen.

**Entscheidung**

Der Chevron bekommt auf Mobil einen eigenen `<button class="site-nav__expand">`
**neben** dem Link, nicht darin. Er trägt `aria-expanded` und `aria-controls`
auf das Untermenü, gesteuert in `modules/navigation.js`.

**Begründung**

- Ein `<button>` darf nicht in einem `<a>` stehen, und der Link soll weiterhin
  zu seiner Seite führen. Ein Element kann nicht gleichzeitig navigieren und
  aufklappen – also braucht es zwei.
- Auf dem Desktop steht der Button auf `display: none`; er ist damit auch nicht
  fokussierbar und taucht in der Tab-Reihenfolge nicht auf. Dort öffnet
  weiterhin `:hover`/`:focus-within`, ganz ohne JavaScript. Der Chevron im Link
  bleibt für den Desktop erhalten, auf Mobil wird er ausgeblendet – zwei kleine
  Spans statt einer Sonderbehandlung.
- `aria-expanded` ist hier wieder pflegbar, weil JavaScript den Zustand hält.

**Auswirkungen**

- **Das Öffnen per `:hover`/`:focus-within` musste auf den Desktop begrenzt
  werden.** Ein Tap löst auf Mobil beides aus und hätte das Untermenü hinter dem
  Rücken des Aufklapp-Buttons geöffnet. Die Begrenzung nutzt
  `@media not all and (max-width: 48rem)` – das exakte Gegenstück zur
  Mobil-Query, damit es keine Breite gibt, in der beide oder keine gelten.
  Ein `min-width`-Wert hätte eine willkürliche Zahl gebraucht.
- Beim Schließen des Panels werden alle Untermenüs eingeklappt. Ein Panel, das
  später mit halb ausgeklappten Zweigen von vorher aufgeht, wirkt zufällig.
- Ein Gruppen-Eintrag der Custom Navigation ist auf Mobil funktionslos
  (`cursor: default`) – aufgeklappt wird über den Chevron daneben.

**Geprüft**

Über echte `click()`-Aufrufe: Panel auf → Untermenü `display: none`; Chevron →
`display: block` und `aria-expanded="true"`; Chevron erneut → wieder zu; Panel
zu und wieder auf → Untermenü eingeklappt. Die Chevron-Drehung wurde über die
berechnete Matrix bestätigt (`rotate(-135deg)`, `translateY(+2px)`).

**Hinweis zur Prüfmethode**

Zwei Messungen waren zunächst irreführend: Direkt nach einem `click()` gelesen,
liefert `getComputedStyle().transform` noch den Startwert der 150-ms-Transition,
und eine Prüfung auf den Teilstring `-0.7` in der Matrix trifft auf beide
Drehrichtungen zu. Aussagekräftig ist erst der Vergleich der vollständigen
Matrizen nach Ablauf der Transition.

**Geprüft**

Sticky gemessen statt geschätzt: nach `scrollTo(0, 700)` liegt
`header.getBoundingClientRect().top` weiterhin bei `0`
(`position: sticky`, `top: 0px`, `z-index: 50`, direktes Kind von `body`, kein
`overflow` auf dem Body, das Sticky brechen würde). Das Burger-Menü wurde über
einen echten `click()` auf den Button geöffnet, nicht über erzwungenes CSS –
Panel deckend, Icon als X, aktiver Punkt fett, Untermenü eingerückt.

---

## Geprüfte Fälle

Mit einer Testkonfiguration über alle Linktypen (danach zurückgesetzt):

| Eingabe | Ergebnis |
| --- | --- |
| Seite (ungelisteter Artikel) | `/blog/erster-artikel` |
| Gruppe ohne Ziel, mit zwei Unterpunkten | `<button>` mit Chevron und Untermenü |
| Unterpunkt ohne Ziel | entfällt – es gibt keine dritte Ebene |
| Seite + Anker `kontakt` | `/komponentenubersicht#kontakt` |
| nur Anker `oben` | `#oben` |
| externe URL, neuer Tab | `target="_blank" rel="noopener noreferrer"` plus `sr-only`-Hinweis |
| `mailto:` / freier Pfad | unverändert im `href` |
| Ziel = Entwurf, ohne Unterpunkte | Eintrag entfällt |
| Ziel = Entwurf, mit Unterpunkten | bleibt als Gruppe, Entwurf nicht verlinkt |
| Eintrag ohne Bezeichnung | entfällt |
| Custom-Modus mit leerer Liste | gar keine Navigation (Seite lädt weiter mit 200) |

Active State auf `/blog/erster-artikel`: der Eintrag selbst trägt
`aria-current="page"`, der Unterpunkt „Blog" ist als Elternbereich hervorgehoben
(`isDescendantOf`), die Gruppe darüber gilt als geöffnet, weil ein Kind offen
ist.
