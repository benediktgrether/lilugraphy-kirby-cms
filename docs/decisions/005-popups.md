# Decisions – Ticket 005 – Popups

## Entscheidung: Ein Popup ist eine Seite, kein Struktur-Eintrag

**Kontext**

Popups brauchen Inhalt, Bild, Anzeigebedingungen, Trigger, Häufigkeit,
Priorität, Consent-Zuordnung, einen Status sowie Duplizieren, Löschen und eine
Vorschau. Bisher lagen alle Dashboard-Daten als Felder bzw. `structure`-Felder
im Site-Content (Tickets 002–004).

**Entscheidung**

Popups sind Seiten mit dem Template `popup` unterhalb der Container-Seite
`popups`. Der Dashboard-Tab „Popups" ist eine `pages`-Section mit
`parent: site.find("popups")`.

**Begründung**

- Anlegen, Bearbeiten, **Duplizieren**, Löschen und Aktivieren/Deaktivieren sind
  damit native Panel-Funktionen. Ein `structure`-Feld kennt kein Duplizieren
  einzelner Einträge und keine Vorschau.
- Jedes Popup bekommt eine eigene UUID – die vom Ticket geforderte eindeutige ID
  für die Speicherung beim Besucher entsteht dadurch von selbst und übersteht
  Umbenennungen.
- Bilder werden als Dateien der jeweiligen Popup-Seite abgelegt statt zentral
  beim Site-Modell.
- Ein Popup-Blueprint kann Tabs, Spalten und Sections nutzen. Das erfüllt „der
  Aufbau soll so vorbereitet werden, dass die Popup-Inhalte später erweitert
  werden können" deutlich besser als ein Drawer mit ~20 Feldern.

**Alternativen**

- `structure`-Feld am Site-Modell (Muster von Footer-Navigation und
  zusätzlichen Scripts). Verworfen: kein Duplizieren, keine Vorschau, keine
  eigene ID, schlecht erweiterbar.
- Popups als Seiten auf oberster Ebene. Verworfen: sie würden im Content-Baum
  neben echten Inhaltsseiten stehen und öffentliche URLs im Wurzelverzeichnis
  belegen.

**Auswirkungen**

Bricht bewusst mit dem Muster der Tickets 002–004. Die `pages`-Section kann
ihren Parent nicht auflösen, wenn der Container `popups` fehlt – und `content/`
ist über `.gitignore` ausgeschlossen, liegt auf einem frischen Server also nicht
vor. Dagegen gibt es zwei Absicherungen, siehe die Entscheidung
„Container-Seite wird garantiert bereitgestellt". Der Container ist per
Blueprint gegen Umbenennen, Verschieben und Löschen gesperrt und im Reiter
„Seiten" über `templatesIgnore` ausgeblendet.

---

## Entscheidung: Der Seitenstatus ist der Popup-Status

**Kontext**

Popups sollen aktiv/inaktiv geschaltet werden können. Kirby-Seiten haben bereits
einen Status.

**Entscheidung**

`listed` = Aktiv, `draft` = Inaktiv. Das Popup-Blueprint bietet nur diese beiden
Status mit deutschen Labels an; `unlisted` entfällt.

**Begründung**

- Statuswechsel, Statusspalte in der Übersicht und der Bestätigungsdialog kommen
  aus dem Panel, kein eigenes Feld nötig.
- Neu angelegte Popups sind automatisch Entwürfe und damit inaktiv – das ist das
  sinnvolle Standardverhalten.
- Ein drittes Feld „aktiv" neben dem Seitenstatus wären zwei Wahrheiten.

**Alternativen**

Ein `toggle`-Feld `active`. Verworfen, siehe oben.

**Auswirkungen**

Popups sind Kinder einer ungelisteten Container-Seite und tauchen deshalb
trotz `listed` nicht in der Navigation auf.

---

## Entscheidung: Feldname `popupImage` statt `image`

**Kontext**

Beim ersten Rendern schlug die Auslieferung mit „Call to a member function
toFile() on null" fehl.

**Entscheidung**

Das Bildfeld heißt `popupImage`.

**Begründung**

`Page::image()` ist eine Kernmethode von Kirby und verdeckt ein gleichnamiges
Content-Feld – `$page->image()` liefert dann ein `File` oder `null` statt eines
`Field`. Das ist die Umkehrung der bereits in Ticket 003 dokumentierten Regel:
dort durfte eine *Methode* nicht wie ein Feld heißen, hier darf ein *Feld* nicht
wie eine Kernmethode heißen.

**Alternativen**

Zugriff über `$page->content()->get('image')`. Verworfen: die Falle bliebe für
jeden bestehen, der später `$page->image()` schreibt.

**Auswirkungen**

Alle Feldnamen dieses und der vorherigen Tickets wurden gegen
`get_class_methods()` von `Page` und `Site` sowie gegen die selbst registrierten
Model-Methods geprüft; `image` war die einzige Kollision.

---

## Entscheidung: Serverseitige Auswahl, clientseitiges Timing

**Kontext**

Anzeigebedingungen, Status und Consent-Kategorie sind Serverwissen; Trigger,
Häufigkeit und Schließen sind Browserwissen.

**Entscheidung**

Der Server rendert nur Popups, die für die aktuelle Seite in Frage kommen
(`$site->popupsFor($page)`). Die komplette Konfiguration reist als
`data-`-Attribute am `<dialog>`-Element mit. `assets/js/popups.js` entscheidet
über Zeitpunkt, Häufigkeit und Schließen.

**Begründung**

- Nicht zutreffende Popups landen gar nicht erst im HTML – kein unnötiges
  Markup, keine Inhalte fremder Seiten im Quelltext.
- Kein globales Konfigurationsobjekt und kein Inline-Script pro Popup: mehrere
  Popups können sich technisch nicht gegenseitig beeinflussen, wie vom Ticket
  gefordert.

**Alternativen**

JSON-Konfiguration in einem `<script type="application/json">`. Verworfen:
zusätzlicher Parsing-Schritt ohne Mehrwert, und die Zuordnung zum Element müsste
über IDs nachgebaut werden.

**Auswirkungen**

Der Zustand liegt in `localStorage` (`popup_<uuid>`) mit den Feldern `shown`,
`shownAt`, `closed`, `closedAt` – genau die vier vom Ticket geforderten
Informationen. „Einmal pro Session" nutzt zusätzlich `sessionStorage`.

---

## Entscheidung: Natives `<dialog>` statt eigener Overlay-Implementierung

**Kontext**

Ein Popup braucht Overlay, Fokus-Handling, Schließen per Escape und per Klick
außerhalb.

**Entscheidung**

Jedes Popup ist ein `<dialog>`, geöffnet mit `showModal()`.

**Begründung**

Modal-Overlay (`::backdrop`), Fokusfalle, Inertisierung des Hintergrunds und
Escape sind eingebaut und barrierefrei. Escape lässt sich über das
`cancel`-Event abschalten, „Klick außerhalb" über `event.target === dialog`
erkennen – beide Optionen bleiben also konfigurierbar.

**Alternativen**

`<div>` mit eigenem Overlay und Fokus-Management. Verworfen: deutlich mehr Code
für ein schlechteres Ergebnis bei der Barrierefreiheit.

**Auswirkungen**

Browser ohne `showModal()` bekommen über `setAttribute('open')` ein nicht-modales
Popup – das Popup bleibt bedienbar, nur ohne Overlay.

---

## Entscheidung: Eigenes CSS/JS ohne Vite-Build

**Kontext**

Das Projekt baut CSS und JS über Vite (`assets/js/app.js` →
`public/assets/`). Das gebaute Tailwind-Bundle liegt fertig im Repository und
enthält keine der für Popups nötigen Klassen (`dialog`, `::backdrop`).

**Entscheidung**

`assets/css/popups.css` und `assets/js/popups.js` als eigenständige, nicht
gebündelte Dateien, direkt über die `css()`/`js()`-Helfer eingebunden – und nur
auf Seiten, auf denen tatsächlich ein Popup ausgeliefert wird.

**Begründung**

- Neue Tailwind-Utilities würden erst nach `pnpm build` im Bundle landen; die
  Popups wären bis dahin unformatiert.
- `dialog::backdrop` und die Keyframes sind mit reinem CSS ohnehin klarer.
- Kein zusätzlicher Build-Schritt für die Auslieferung des Tickets nötig.

**Alternativen**

- Tailwind-Klassen im Snippet. Verworfen, siehe oben.
- Inline-`<style>`/`<script>`. Verworfen: nicht cachebar.

**Auswirkungen**

Wird das Design später vereinheitlicht, kann `popups.css` in den
Tailwind-Build wandern; die Klassennamen (`popup`, `popup__body`, …) bleiben
dabei erhalten.

---

## Entscheidung: Vorschau über die Popup-Seite, nur für angemeldete Benutzer

**Kontext**

Das Ticket verlangt eine Vorschau im Dashboard, ohne das Popup vorher
öffentlich zu aktivieren.

**Entscheidung**

`site/templates/popup.php` rendert die Seite mit dem geöffneten Popup im
Vorschaumodus (`data-popup-preview`). Erreichbar über den „Öffnen"-Button des
Panels. Besucher ohne Anmeldung werden auf die Startseite umgeleitet, die
Container-Seite `popups` ebenso.

**Begründung**

- Es ist die echte Darstellung mit echtem Markup, CSS und Schließen-Verhalten –
  genau das, was das Ticket geprüft haben will.
- Der „Öffnen"-Button funktioniert bei Kirby auch für Entwürfe, die Vorschau
  klappt also für inaktive Popups.
- Im Vorschaumodus werden Häufigkeit und Consent übersprungen und **kein**
  Zustand gespeichert – eine Vorschau darf das Verhalten auf der echten Seite
  nicht verändern.
- Die Anmeldepflicht verhindert, dass aktive Popups zusätzlich als öffentliche
  Einzelseiten auftauchen.

**Alternativen**

Eigene Panel-View oder Dialog mit nachgebautem Popup. Verworfen: doppelte
Darstellung, die von der echten Ausgabe abweichen kann.

**Auswirkungen**

`popupsFor()` liefert für Seiten unterhalb von `popups` bewusst nichts zurück,
damit die Vorschauseite nicht zusätzlich die regulären Popups einblendet.

---

## Entscheidung: Consent-Kopplung auf zwei Ebenen

**Kontext**

Das Ticket verlangt, dass die Consent-Logik aus Ticket 003 nicht umgangen wird,
lässt aber zu, dass technisch notwendige Speicherung ohne Einwilligung erfolgt.

**Entscheidung**

Jedes Popup hat eine Consent-Kategorie mit dem Standard „Technisch notwendig".

- **Serverseitig:** Popups mit einer anderen Kategorie werden nur ausgeliefert,
  wenn `$site->consentAllows($category)` aus Ticket 003 zustimmt – also nur,
  wenn der Cookie Consent aktiv **und** die Kategorie freigeschaltet ist.
- **Clientseitig:** Vor dem Öffnen wird zusätzlich
  `CookieConsent.acceptedCategory()` geprüft. Fehlt die Zustimmung, wartet das
  Popup auf `cc:onConsent` / `cc:onChange` und öffnet erst danach.

**Begründung**

- Die Server-Prüfung nutzt exakt die in Ticket 003 gebaute Logik, es entsteht
  keine zweite Consent-Auswertung.
- Die Client-Prüfung ist nötig, weil der Server die Entscheidung des Besuchers
  nicht kennt; sie berücksichtigt auch einen späteren Widerruf.
- Für „technisch notwendig" wird `localStorage` ohne Einwilligung genutzt: es
  werden ausschließlich Zeitstempel des eigenen Popups gespeichert, ohne
  Personenbezug und ohne Dritte. Diese Speicherung ist erforderlich, um den
  Wunsch des Besuchers („nicht wieder anzeigen") überhaupt umsetzen zu können.

**Alternativen**

Popups grundsätzlich an eine Consent-Kategorie binden. Verworfen: ein rein
redaktioneller Hinweis wäre dann ohne Cookie-Banner nicht mehr anzeigbar.

**Auswirkungen und Annahme**

Die Einstufung als „technisch notwendig" ist eine Voreinstellung, keine
Rechtsberatung: Wird ein Popup für Marketing oder Personalisierung genutzt, muss
die Kategorie im Popup umgestellt werden. Der Hilfetext des Feldes weist darauf
hin.

---

## Entscheidung: Priorität als Zahl, nie zwei Popups gleichzeitig

**Kontext**

Erfüllen mehrere aktive Popups die Bedingungen einer Seite, dürfen sie nicht
übereinander erscheinen.

**Entscheidung**

Zahlenfeld `priority` (Standard 10, höher gewinnt). Der Server sortiert danach,
das JavaScript armiert die Trigger in dieser Reihenfolge und lässt zu jedem
Zeitpunkt nur ein Popup offen.

**Begründung**

- Explizite Zahlen entsprechen dem Vorbild aus dem Ticket und sind unabhängig
  von der Sortierreihenfolge im Panel – Entwürfe haben in Kirby ohnehin keine
  Sortiernummer.
- Ein bereits geöffnetes Popup blockiert alle anderen. Trigger, die währenddessen
  auslösen, werden verworfen statt aufgestaut.

**Alternativen**

- Manuelle Sortierung per Drag & Drop. Verworfen: für Entwürfe (= inaktive
  Popups) nicht verfügbar.
- Nachrücken nach dem Schließen. Verworfen: das Ticket fordert es nicht, und ein
  Popup direkt nach dem Schließen des vorigen wäre aufdringlich.

**Auswirkungen**

Die Übersicht im Dashboard ist nach Priorität sortiert und zeigt sie als eigene
Spalte.

---

## Entscheidung: Container-Seite wird garantiert bereitgestellt

**Kontext**

`content/` steht in `.gitignore`. Auf einem frisch ausgerollten Server existiert
keine einzige Seite. Der Dashboard-Reiter „Popups" löst seinen Parent über
`site.find("popups")` auf und quittiert das mit

> The parent for the query "site.find("popups")" cannot be found in the section "popups"

Zusätzlich liefert das Frontend ohne Startseite einen 404.

**Entscheidung**

Zwei Ebenen:

1. **`bin/install.php`** (auch als `composer seed`) legt System- und
   Beispielinhalte an: die Container `popups` und `shared-media`, eine
   Fehlerseite, fünf Beispielseiten, ein Beispiel-Popup als Entwurf sowie
   fehlende Grundeinstellungen in `site.txt`. Das Skript ist idempotent und
   überschreibt weder vorhandene Seiten noch bereits gepflegte Felder.
2. Ein Hook `system.loadPlugins:after` im Popups-Plugin legt den Container
   `popups` an, falls er fehlt – als reines Verzeichnis plus Textdatei, ohne
   Kirby-Berechtigungsprüfung. Fehler werden bewusst verschluckt.

**Begründung**

- Der Installer ist der vorgesehene Weg und richtet gleichzeitig eine
  brauchbare Grundstruktur ein, statt nur einen leeren Container anzulegen.
- Der Hook ist das Sicherheitsnetz: wird das Skript beim Deployment vergessen,
  zeigt das Panel trotzdem keinen Fehler. Er prüft nur ein `is_dir()` und läuft
  vor dem ersten Lesen von Inhalten, sodass Kirby die Seite noch im selben
  Request sieht.
- Der Container wird direkt im Dateisystem erzeugt, weil `createChild()` einen
  authentifizierten Benutzer voraussetzt – den es beim allerersten Aufruf einer
  frischen Installation noch nicht gibt.

**Alternativen**

- Nur der Installer. Verworfen: ein vergessener Aufruf führt zu einer
  Fehlermeldung im Panel, genau das sollte ausgeschlossen werden.
- `content/popups/` doch ins Repository aufnehmen. Verworfen: widerspricht der
  bewussten Entscheidung, Inhalte nicht zu versionieren.
- Container per `query` statt `parent` auflösen. Verworfen: dann würden neue
  Popups im Wurzelverzeichnis statt unterhalb des Containers angelegt.

**Auswirkungen**

Die Fehlerseite muss im Installer über einen temporären Slug angelegt und
anschließend umbenannt werden: Kirby verbietet jede Statusänderung der
Error-Page, auch beim Anlegen. Referenzen auf andere Seiten (Footer-Navigation,
Buttons) werden als `page://uuid` gesetzt – `link`-Felder lehnen relative Pfade
mit „The link type is not allowed" ab.
