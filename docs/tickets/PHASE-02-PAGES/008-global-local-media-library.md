# Ticket 008 – Global & Local Media Library

## Ziel

Für die Seitenverwaltung soll eine **globale und lokale Medienbibliothek** umgesetzt werden.

Medien sollen dabei auf zwei Arten verwaltet werden können:

1. **Global Media** – zentral verfügbare Medien, die auf mehreren Seiten verwendet werden können
2. **Local Media** – Medien, die direkt zu einer bestimmten Seite gehören

Beim Auswählen eines Bildes oder einer Datei soll der Benutzer entscheiden können, ob er ein vorhandenes globales Medium verwendet oder ein lokales Medium der aktuellen Seite.

Die Umsetzung soll sich am Konzept **„Global and Local Media Library“** aus dem bereitgestellten Referenzvideo orientieren.

---

# Global Media Library

## Ziel

Globale Medien sollen zentral verwaltet und auf beliebig vielen Seiten wiederverwendet werden können.

Ein Bild muss dadurch nicht mehrfach hochgeladen werden, wenn es auf mehreren Seiten verwendet wird.

Beispiele:

- Logos
- Teamfotos
- allgemeine Unternehmensbilder
- Icons
- wiederkehrende Hintergrundbilder
- Downloads
- PDFs

---

## Globale Medien verwalten

Im Dashboard soll eine zentrale **Media Library** zur Verfügung stehen.

Dort sollen globale Medien:

- hochgeladen
- angesehen
- ausgewählt
- bearbeitet
- ersetzt
- gelöscht

werden können.

Die Umsetzung soll möglichst auf den nativen Datei- und Medienfunktionen von Kirby basieren.

Es soll keine unnötige parallele Medienverwaltung aufgebaut werden.

---

# Local Media

## Ziel

Zusätzlich zur globalen Medienbibliothek sollen Seiten weiterhin eigene lokale Dateien besitzen können.

Diese Dateien gehören ausschließlich zur jeweiligen Seite.

Beispiel:

`Leistungen → Photovoltaik`

könnte eigene Bilder besitzen:

- `photovoltaik-dach.jpg`
- `solaranlage.jpg`
- `wechselrichter.jpg`

Diese Bilder müssen nicht automatisch in der globalen Media Library erscheinen.

---

## Lokale Medien verwalten

Beim Bearbeiten einer Seite sollen die lokalen Medien der aktuellen Seite angezeigt und verwaltet werden können.

Lokale Medien sollen:

- hochgeladen
- angesehen
- ausgewählt
- bearbeitet
- ersetzt
- gelöscht

werden können.

Die Dateien sollen über die native Kirby Page-/File-Struktur der jeweiligen Seite gespeichert werden.

---

# Medien auswählen

Wenn innerhalb einer Seite ein Bild oder eine Datei ausgewählt werden soll, soll der Benutzer Zugriff auf beide Medienquellen haben.

Beispielsweise über:

- **Local Media**
- **Global Media**

Der Benutzer soll dadurch einfach zwischen lokalen und globalen Medien wechseln können.

---

# Local Media

Im Bereich **Local Media** werden ausschließlich Dateien der aktuell bearbeiteten Seite angezeigt.

Neue Dateien können direkt dort hochgeladen werden.

---

# Global Media

Im Bereich **Global Media** werden die zentral verfügbaren Medien angezeigt.

Ein vorhandenes globales Medium kann ausgewählt und auf der aktuellen Seite verwendet werden.

Das globale Medium soll dabei **nicht erneut kopiert oder hochgeladen** werden.

Mehrere Seiten sollen dasselbe globale Medium referenzieren können.

---

# Wiederverwendung globaler Medien

Ein globales Medium kann gleichzeitig auf mehreren Seiten verwendet werden.

Beispiel:

`global/team.jpg`

wird verwendet auf:

- Startseite
- Über uns
- Karriere

Es soll nur eine zentrale Datei existieren.

Wird das Medium zentral aktualisiert bzw. ersetzt, sollen alle Verwendungen weiterhin auf dieses globale Medium zeigen.

---

# Medieninformationen

Für Medien sollen die vorhandenen Kirby-Metadaten verwendet bzw. erweitert werden können.

Für Bilder sollen mindestens folgende Informationen gepflegt werden können:

- Alt-Text
- Titel
- Beschreibung

Der **Alt-Text** ist insbesondere für Barrierefreiheit und SEO relevant.

Die Metadaten sollen am Medium gespeichert werden und bei erneuter Verwendung wieder zur Verfügung stehen.

---

# Dateitypen

Die Media Library soll mindestens die im Projekt benötigten Standard-Medientypen unterstützen.

Dazu gehören insbesondere:

### Bilder

- JPG / JPEG
- PNG
- WebP
- SVG, sofern sicher unterstützt

### Dokumente

- PDF

Weitere Dateitypen sollen sich nach der bestehenden Kirby-Konfiguration richten.

---

# Bilder auswählen

Bei Bildfeldern soll nur die Auswahl geeigneter Bilddateien möglich sein.

Bei allgemeinen Dateifeldern können entsprechend weitere erlaubte Dateitypen ausgewählt werden.

Bestehende Kirby-Blueprint- und File-Regeln sollen dafür verwendet werden.

---

# Upload

Dateien sollen sowohl:

- in die globale Media Library
- als auch direkt zu einer Seite

hochgeladen werden können.

Beim Upload müssen bestehende Kirby-Regeln und Sicherheitsmechanismen berücksichtigt werden.

Insbesondere sollen:

- Dateitypen validiert werden
- Dateinamen korrekt behandelt werden
- bestehende Upload-Limits berücksichtigt werden

---

# Löschen globaler Medien

Beim Löschen eines globalen Mediums muss berücksichtigt werden, dass dieses möglicherweise auf mehreren Seiten verwendet wird.

Ein globales Medium darf nicht unbemerkt gelöscht werden, wenn dadurch bestehende Verwendungen beschädigt werden.

Vor dem Löschen soll deshalb geprüft werden, ob das Medium noch verwendet wird.

Falls Verwendungen existieren, soll der Benutzer entsprechend darauf hingewiesen werden.

Beispiel:

`Dieses Bild wird aktuell auf 4 Seiten verwendet.`

Das weitere Verhalten soll sich an der bestehenden Architektur und den Möglichkeiten von Kirby orientieren.

Eine relevante technische Entscheidung hierzu muss in der Decision-Datei dokumentiert werden.

---

# Local zu Global

Ein lokal hochgeladenes Medium soll bei Bedarf zu einem globalen Medium gemacht werden können.

Dadurch kann beispielsweise ein ursprünglich nur auf einer Seite verwendetes Bild später zentral wiederverwendet werden.

Dabei muss eindeutig definiert sein, ob das Medium:

- verschoben
- kopiert
- oder als globales Medium neu angelegt

wird.

Die konkrete technische Umsetzung soll anhand der bestehenden Kirby-Struktur entschieden und in der Decision-Datei dokumentiert werden.

---

# Darstellung

Die Medienauswahl soll visuell erfolgen.

Bilder sollen nach Möglichkeit als Thumbnail dargestellt werden.

Für jedes Medium sollen relevante Informationen erkennbar sein, beispielsweise:

- Vorschaubild
- Dateiname
- Dateityp

Die Oberfläche soll sich in das bestehende Dashboard einfügen.

---

# Zusammenspiel mit anderen Tickets

Die Media Library soll von anderen Funktionen wiederverwendet werden können.

Dazu gehören insbesondere:

- Seiteninhalte
- SEO Social Images aus Ticket 006
- Open-Graph-Bilder
- Logo und Favicon
- Popup-Bilder

Es soll nicht für jedes Feature eine eigene unabhängige Datei-Auswahl implementiert werden.

Die Media Library soll die gemeinsame Grundlage für die Medienauswahl im Dashboard bilden.

---

# Technische Anforderungen

Die nativen Datei- und Medienfunktionen von Kirby sollen bevorzugt verwendet werden.

Insbesondere sollen bestehende Mechanismen für:

- Page Files
- File Blueprints
- File Metadata
- Uploads
- File Picker
- Kirby Panel

geprüft und wiederverwendet werden.

Vor der Implementierung soll Claude Code analysieren, wie die Trennung zwischen globalen und lokalen Medien am sinnvollsten mit Kirby umgesetzt werden kann.

Die gewählte Architektur muss in:

`decisions/008-global-local-media-library.md`

dokumentiert werden.

Dabei soll insbesondere dokumentiert werden:

- wo globale Medien gespeichert werden
- wie globale Medien referenziert werden
- wie lokale Medien gespeichert werden
- wie globale und lokale Medien gemeinsam ausgewählt werden
- wie Verwendungen globaler Medien erkannt werden
- wie mit dem Löschen verwendeter globaler Medien umgegangen wird
- wie Local → Global umgesetzt wird

---

# Akzeptanzkriterien

## Global Media

- [ ] Eine zentrale globale Media Library steht zur Verfügung
- [ ] Globale Medien können hochgeladen werden
- [ ] Globale Medien können angesehen werden
- [ ] Globale Medien können ausgewählt werden
- [ ] Globale Medien können bearbeitet bzw. ersetzt werden
- [ ] Globale Medien können gelöscht werden
- [ ] Globale Medien können auf mehreren Seiten verwendet werden
- [ ] Ein globales Medium wird bei mehrfacher Verwendung nicht dupliziert

## Local Media

- [ ] Jede Seite kann eigene lokale Medien besitzen
- [ ] Lokale Medien werden nur im Kontext der jeweiligen Seite verwaltet
- [ ] Lokale Medien können hochgeladen werden
- [ ] Lokale Medien können ausgewählt werden
- [ ] Lokale Medien können bearbeitet bzw. ersetzt werden
- [ ] Lokale Medien können gelöscht werden

## Medienauswahl

- [ ] Bei der Medienauswahl kann zwischen Local Media und Global Media gewechselt werden
- [ ] Lokale Medien der aktuellen Seite werden angezeigt
- [ ] Globale Medien werden angezeigt
- [ ] Globale Medien können direkt ausgewählt werden, ohne sie lokal zu kopieren
- [ ] Bilder werden mit einer Vorschau dargestellt

## Metadaten

- [ ] Alt-Text kann für Bilder gepflegt werden
- [ ] Titel kann gepflegt werden
- [ ] Beschreibung kann gepflegt werden
- [ ] Metadaten bleiben bei erneuter Verwendung eines globalen Mediums erhalten

## Sicherheit

- [ ] Erlaubte Dateitypen werden validiert
- [ ] Bestehende Kirby-Upload-Regeln werden berücksichtigt
- [ ] Nicht erlaubte Dateien werden abgewiesen

## Verwendungen

- [ ] Vor dem Löschen eines globalen Mediums werden bestehende Verwendungen berücksichtigt
- [ ] Der Benutzer wird vor möglichen Auswirkungen gewarnt
- [ ] Mehrfach verwendete globale Medien werden nicht versehentlich ohne Hinweis entfernt

## Integration

- [ ] Die Media Library kann von anderen Dashboard-Bereichen wiederverwendet werden
- [ ] SEO-Bilder können zukünftig aus der Media Library ausgewählt werden
- [ ] Popup-Bilder können zukünftig aus der Media Library ausgewählt werden
- [ ] Es wird keine separate Medienverwaltung pro Feature aufgebaut

## Architektur

- [ ] Native Kirby-Funktionen werden soweit sinnvoll verwendet
- [ ] Globale und lokale Medien besitzen eine klar definierte Struktur
- [ ] Die Architektur ist in `decisions/008-global-local-media-library.md` dokumentiert
