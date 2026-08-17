# Ticket 001 – Seiten

## Ziel

Hier sollen die Seiten gepflegt werden.

Die Seiten können einen der folgenden Status haben:

- **Draft** – Die Seite befindet sich noch in Bearbeitung.
- **Unlisted** – Die Seite ist veröffentlicht, wird aber nicht in der normalen Seitennavigation angezeigt.
- **Public** – Die Seite ist veröffentlicht und öffentlich sichtbar.

Die Seiten sollen abhängig von ihrem Status in einzelnen Reitern dargestellt werden.

## Anforderungen

### Seitenübersicht

Es soll eine Übersicht aller vorhandenen Seiten geben.

Die Übersicht wird in folgende Reiter aufgeteilt:

- Draft
- Unlisted
- Public

Beim Wechsel des Reiters werden nur die Seiten mit dem entsprechenden Status angezeigt.

### Seite erstellen

Über die Seitenübersicht soll eine neue Seite erstellt werden können.

Eine neu erstellte Seite erhält standardmäßig den Status **Draft**.

### Seite bearbeiten

Eine bestehende Seite kann aus der Übersicht heraus geöffnet und bearbeitet werden.

Der Status einer Seite kann zwischen folgenden Werten geändert werden:

- Draft
- Unlisted
- Public

Nach einer Statusänderung soll die Seite im entsprechenden Reiter erscheinen.

### Seite löschen

Eine bestehende Seite kann gelöscht werden.

Vor dem Löschen soll eine Bestätigung erfolgen, damit eine Seite nicht versehentlich gelöscht wird.

## Verhalten

Wenn ein Reiter keine Seiten enthält, soll ein entsprechender Empty State angezeigt werden.

Beim Laden der Seiten soll ein Ladezustand angezeigt werden.

Fehler beim Laden, Speichern oder Löschen einer Seite sollen verständlich dargestellt werden.

## Akzeptanzkriterien

- [ ] Alle vorhandenen Seiten können angezeigt werden.
- [ ] Seiten sind nach Draft, Unlisted und Public getrennt.
- [ ] Zwischen den drei Reitern kann gewechselt werden.
- [ ] Eine neue Seite kann erstellt werden.
- [ ] Neue Seiten haben standardmäßig den Status Draft.
- [ ] Eine bestehende Seite kann bearbeitet werden.
- [ ] Der Status einer Seite kann geändert werden.
- [ ] Nach einer Statusänderung erscheint die Seite im richtigen Reiter.
- [ ] Eine Seite kann nach Bestätigung gelöscht werden.
- [ ] Für leere Reiter wird ein Empty State angezeigt.
- [ ] Lade- und Fehlerzustände werden berücksichtigt.
