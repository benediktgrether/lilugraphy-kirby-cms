# Ticket 005 – Popups

## Ziel

Im Dashboard sollen mehrere Popups erstellt, bearbeitet und verwaltet werden können.

Die Funktionsweise soll sich an den **Popup-Funktionen von Elementor Pro für WordPress** orientieren.

Für jedes Popup soll festgelegt werden können:

- welchen Inhalt es besitzt
- wo es angezeigt wird
- wann es angezeigt wird
- wie häufig es einem Besucher angezeigt wird
- ob die Anzeige über ein Cookie gespeichert wird

Es sollen beliebig mehrere Popups angelegt werden können.

---

## Popup-Übersicht

Im Dashboard soll es eine Übersicht aller vorhandenen Popups geben.

Pro Popup sollen mindestens folgende Informationen dargestellt werden:

- Name
- Status
- Anzeigebedingung
- Trigger

Folgende Status sollen möglich sein:

- Aktiv
- Inaktiv

Über die Übersicht können Popups:

- erstellt
- bearbeitet
- aktiviert/deaktiviert
- dupliziert
- gelöscht

werden.

---

## Popup erstellen

Beim Erstellen eines Popups soll zunächst ein interner Name vergeben werden.

Beispiel:

`Sommeraktion 2026`

Der Name dient ausschließlich der Verwaltung im Dashboard und muss nicht auf der Webseite ausgegeben werden.

---

## Popup-Inhalt

Für ein Popup sollen Inhalte gepflegt werden können.

Mindestens folgende Inhalte sollen möglich sein:

- Überschrift
- Text
- Bild
- Button

### Button

Für einen Button sollen folgende Angaben möglich sein:

- Beschriftung
- Ziel-URL
- optional in neuem Tab öffnen

Der Aufbau soll so vorbereitet werden, dass die Popup-Inhalte später erweitert werden können.

---

## Anzeigebedingungen

Für jedes Popup muss festgelegt werden können, **auf welchen Seiten es angezeigt werden darf**.

Die Funktionsweise soll sich an den Include-/Exclude-Bedingungen von Elementor orientieren.

### Gesamte Webseite

Das Popup kann auf der gesamten Webseite angezeigt werden.

Beispiel:

`Include → Entire Site`

### Bestimmte Seiten

Das Popup kann ausschließlich auf ausgewählten Seiten angezeigt werden.

Beispiel:

`Include → Pages → Kontakt`

### Seiten ausschließen

Einzelne Seiten können von der Anzeige ausgeschlossen werden.

Beispiel:

`Include → Entire Site`

`Exclude → Impressum`

`Exclude → Datenschutz`

Damit würde das Popup auf allen Seiten außer Impressum und Datenschutz angezeigt werden.

### Mehrere Bedingungen

Es sollen mehrere Include- und Exclude-Bedingungen miteinander kombiniert werden können.

Exclude-Bedingungen haben dabei Vorrang vor Include-Bedingungen.

---

## Trigger

Für jedes Popup soll festgelegt werden können, **wann es geöffnet wird**.

Folgende Trigger sollen unterstützt werden:

### Beim Laden der Seite

Das Popup wird nach dem Laden der Seite angezeigt.

Optional soll eine Verzögerung eingestellt werden können.

Beispiel:

`5 Sekunden`

### Nach Scrollen

Das Popup wird angezeigt, nachdem der Besucher einen bestimmten Anteil der Seite gescrollt hat.

Beispiel:

`50 %`

### Exit Intent

Das Popup kann angezeigt werden, wenn erkannt wird, dass der Besucher die Seite verlassen möchte.

Diese Funktion soll nur auf Geräten bzw. in Browser-Situationen verwendet werden, in denen Exit Intent sinnvoll erkannt werden kann.

---

## Häufigkeit der Anzeige

Für jedes Popup soll eingestellt werden können, wie häufig es einem Besucher angezeigt wird.

Mögliche Einstellungen:

- Bei jedem Besuch anzeigen
- Einmal pro Session
- Einmal pro Tag
- Einmal innerhalb einer frei definierbaren Anzahl von Tagen
- Nur einmal anzeigen

Beispiel:

`Popup nach Schließen für 30 Tage nicht erneut anzeigen`

---

## Cookie / Speicherung

Die Information, ob bzw. wann ein Popup angezeigt oder geschlossen wurde, soll beim Besucher gespeichert werden.

Jedes Popup benötigt dafür eine eindeutige ID, damit mehrere Popups unabhängig voneinander behandelt werden können.

Beispielsweise:

`popup_123`

Die Speicherung soll mindestens berücksichtigen können:

- Popup wurde angezeigt
- Popup wurde geschlossen
- Zeitpunkt der letzten Anzeige
- Zeitpunkt des Schließens

Die gespeicherten Informationen werden verwendet, um die eingestellte Anzeigehäufigkeit einzuhalten.

---

## Cookie Consent

Die Popup-Funktion muss mit dem bestehenden Cookie-Consent-Konzept kompatibel sein.

Für technisch notwendige Einstellungen soll geprüft werden, ob eine Speicherung ohne zusätzliche Einwilligung möglich bzw. erforderlich ist.

Werden Popups für Marketing, Tracking oder personalisierte Inhalte verwendet, muss die entsprechende Cookie-Consent-Kategorie berücksichtigt werden.

Die Popup-Logik darf die in Ticket 003 definierte Consent-Logik nicht umgehen.

---

## Schließen des Popups

Jedes Popup muss vom Besucher geschlossen werden können.

Dafür soll ein sichtbarer Schließen-Button vorhanden sein.

Optional soll eingestellt werden können, ob das Popup zusätzlich geschlossen werden kann durch:

- Klick außerhalb des Popups
- Escape-Taste

Nach dem Schließen wird die konfigurierte Anzeigehäufigkeit berücksichtigt.

---

## Mehrere Popups

Es können mehrere Popups gleichzeitig im Dashboard angelegt und aktiviert sein.

Jedes Popup besitzt eigene:

- Inhalte
- Anzeigebedingungen
- Trigger
- Anzeigehäufigkeit
- Cookie-/Speicherinformationen

Die Einstellungen eines Popups dürfen andere Popups nicht beeinflussen.

---

## Konflikte zwischen mehreren Popups

Es kann vorkommen, dass auf einer Seite mehrere aktive Popups gleichzeitig die Bedingungen erfüllen.

In diesem Fall dürfen nicht mehrere Popups gleichzeitig übereinander geöffnet werden.

Popups sollen deshalb eine **Priorität** erhalten können.

Beispiel:

- Popup A – Priorität 10
- Popup B – Priorität 20

Das Popup mit der höheren Priorität wird zuerst berücksichtigt.

Während bereits ein Popup geöffnet ist, darf kein weiteres Popup gleichzeitig geöffnet werden.

---

## Vorschau

Im Dashboard soll eine Vorschau des Popups möglich sein.

Dadurch kann das Popup überprüft werden, ohne es vorher auf der öffentlichen Webseite aktivieren zu müssen.

Die Vorschau soll insbesondere ermöglichen, folgende Dinge zu überprüfen:

- Inhalt
- Bild
- Button
- Darstellung
- Schließen-Funktion

---

## Akzeptanzkriterien

### Verwaltung

- [ ] Mehrere Popups können angelegt werden
- [ ] Popups können bearbeitet werden
- [ ] Popups können dupliziert werden
- [ ] Popups können gelöscht werden
- [ ] Popups können aktiviert und deaktiviert werden
- [ ] Popups besitzen einen internen Namen

### Inhalt

- [ ] Überschrift kann gepflegt werden
- [ ] Text kann gepflegt werden
- [ ] Bild kann hinterlegt werden
- [ ] Button kann konfiguriert werden
- [ ] Button-Ziel kann hinterlegt werden

### Anzeigebedingungen

- [ ] Popup kann auf der gesamten Webseite angezeigt werden
- [ ] Popup kann nur auf ausgewählten Seiten angezeigt werden
- [ ] Einzelne Seiten können ausgeschlossen werden
- [ ] Mehrere Include-/Exclude-Regeln können kombiniert werden
- [ ] Exclude-Regeln haben Vorrang vor Include-Regeln

### Trigger

- [ ] Popup kann beim Seitenaufruf geöffnet werden
- [ ] Eine Verzögerung kann eingestellt werden
- [ ] Popup kann nach einer bestimmten Scrolltiefe geöffnet werden
- [ ] Exit Intent kann als Trigger verwendet werden

### Häufigkeit & Speicherung

- [ ] Anzeige bei jedem Besuch ist möglich
- [ ] Anzeige einmal pro Session ist möglich
- [ ] Anzeige einmal pro Tag ist möglich
- [ ] Eine individuelle Anzahl von Tagen kann eingestellt werden
- [ ] Popup kann dauerhaft nach einmaliger Anzeige ausgeblendet werden
- [ ] Speicherung erfolgt individuell pro Popup
- [ ] Schließen eines Popups wird berücksichtigt

### Mehrere Popups

- [ ] Mehrere Popups können gleichzeitig aktiv sein
- [ ] Einstellungen werden pro Popup getrennt gespeichert
- [ ] Popups können priorisiert werden
- [ ] Mehrere Popups werden nicht gleichzeitig übereinander geöffnet

### Bedienung

- [ ] Popup besitzt einen sichtbaren Schließen-Button
- [ ] Schließen über Klick außerhalb kann konfiguriert werden
- [ ] Schließen über Escape kann konfiguriert werden
- [ ] Popup kann im Dashboard als Vorschau angezeigt werden

### Cookie Consent

- [ ] Popup-Speicherung ist mit der bestehenden Consent-Lösung kompatibel
- [ ] Marketing-/Tracking-Popups berücksichtigen die entsprechende Consent-Kategorie
- [ ] Die Consent-Logik aus Ticket 003 wird nicht umgangen
