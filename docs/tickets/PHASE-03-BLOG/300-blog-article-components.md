# Ticket 009 – Blog Article Components

## Ziel

Der bestehende Article-Blueprint soll erweitert werden, damit Blogartikel nicht nur aus einem einfachen Writer-Feld bestehen, sondern aus verschiedenen wiederverwendbaren Content-Komponenten aufgebaut werden können.

Die Komponenten sollen über die nativen Möglichkeiten von Kirby umgesetzt werden.

Bestehende Funktionen wie:

- Article-Metadaten
- Cover
- SEO-Tab
- Global & Local Media Library

sollen erhalten bleiben und wiederverwendet werden.

---

# Aktueller Stand

Der Article-Blueprint besitzt aktuell folgende Struktur:

```yaml
title: Article
icon: text

tabs:
    content:
        icon: text
        label: Article
        columns:
            main:
                width: 2/3
                sections:
                    content:
                        type: fields
                        fields:
                            excerpt:
                                type: textarea
                                buttons: false
                            text:
                                type: writer

            sidebar:
                width: 1/3
                sections:
                    meta:
                        type: fields
                        fields:
                            date:
                                type: date
                                time: false
                                default: today
                            cover:
                                type: files
                                multiple: false
                                query: page.mediaImages
                                info: "{{ file.mediaSourceLabel }}"

    seo: tabs/seo
```

Das bestehende einfache `text`-Feld soll durch einen flexibleren Komponenten-/Blockbereich ersetzt bzw. entsprechend weiterentwickelt werden.

---

# Article Content

Der eigentliche Artikelinhalt soll aus mehreren Komponenten aufgebaut werden können.

Die Komponenten können:

- hinzugefügt
- entfernt
- bearbeitet
- dupliziert
- in ihrer Reihenfolge verändert

werden.

Für die Umsetzung sollen bevorzugt die nativen **Kirby Blocks** verwendet werden.

Es soll kein eigener Page Builder entwickelt werden, wenn Kirby Blocks die benötigte Funktion bereits bereitstellt.

---

# Komponenten

## Text

Eine Text-Komponente für normalen Fließtext.

Der Editor soll die für Blogartikel üblichen Formatierungen unterstützen.

Mindestens:

- Absätze
- Fett
- Kursiv
- Links
- Aufzählungen
- nummerierte Listen

Überschriften innerhalb des Artikels sollen ebenfalls möglich sein.

Dabei soll auf eine sinnvolle semantische Heading-Struktur geachtet werden.

Die `H1` bleibt grundsätzlich dem Artikeltitel vorbehalten.

Innerhalb des Contents sollen daher insbesondere `H2`, `H3` und bei Bedarf weitere untergeordnete Überschriften verwendet werden können.

---

## Bild

Eine einzelne Bild-Komponente.

Das Bild soll über die bestehende Media-Library-Logik aus Ticket 008 ausgewählt werden können.

Dabei sollen sowohl:

- Local Media
- Global Media

verwendet werden können.

Optional sollen für die Verwendung des Bildes zusätzliche Angaben möglich sein:

- Bildunterschrift
- Ausrichtung / Darstellung

Der Alt-Text soll nach Möglichkeit aus den Metadaten des ausgewählten Mediums übernommen werden.

---

## Bildergalerie

Eine Galerie-Komponente für mehrere Bilder.

Der Benutzer soll mehrere Bilder auswählen und deren Reihenfolge bestimmen können.

Auch hier sollen lokale und globale Medien aus Ticket 008 verwendet werden können.

Die Galerie soll sich responsive in das bestehende Frontend einfügen.

---

## Zitat

Eine Komponente zur Hervorhebung eines Zitats.

Felder:

- Zitat
- Autor / Quelle optional

Die Ausgabe soll semantisch sinnvoll als `blockquote` erfolgen.

---

## Hinweis / Callout

Eine hervorgehobene Content-Box innerhalb des Artikels.

Diese kann beispielsweise verwendet werden für:

- Hinweise
- Tipps
- wichtige Informationen
- Warnungen

Felder:

- Überschrift optional
- Text
- Typ / Variante

Mögliche Varianten:

- Information
- Tipp
- Hinweis
- Warnung

Die Darstellung soll sich in das bestehende Designsystem der Webseite einfügen.

---

## Button / Call to Action

Eine einfache CTA-Komponente.

Felder:

- Beschriftung
- Ziel
- optional in neuem Tab öffnen

Als Ziel soll nach Möglichkeit zwischen einer internen Seite und einer externen URL unterschieden werden können.

---

## Trennlinie

Eine einfache visuelle und semantische Trennung zwischen zwei Inhaltsbereichen.

Die Ausgabe soll sich am bestehenden Frontend orientieren.

---

## Video

Eine Video-Komponente für externe Videos.

Mindestens sollen URLs unterstützter Video-Plattformen hinterlegt werden können.

Bei externen Video-Inhalten muss die bestehende Cookie-Consent-Logik aus Ticket 003 berücksichtigt werden.

Externe Inhalte dürfen nicht die bestehende Consent-Logik umgehen.

Wenn für einen Anbieter eine Zustimmung zur Kategorie **Erfahrung / Externe Inhalte** notwendig ist, darf der externe Inhalt erst nach entsprechender Zustimmung geladen werden.

Vor der Zustimmung soll nach Möglichkeit ein geeigneter Platzhalter dargestellt werden.

---

# Bestehende Article-Felder

## Excerpt

Das bestehende `excerpt`-Feld bleibt erhalten.

Es dient weiterhin als Kurzbeschreibung bzw. Teaser des Artikels.

---

## Datum

Das bestehende Veröffentlichungsdatum bleibt erhalten.

```yaml
date:
    type: date
    time: false
    default: today
```

---

## Cover

Das bestehende Cover-Bild bleibt erhalten.

Die Auswahl soll weiterhin mit der Media-Library-Logik kompatibel sein.

Wenn Ticket 008 bereits umgesetzt wurde, sollen sowohl globale als auch lokale Medien verwendet werden können.

---

# SEO

Der bestehende SEO-Tab:

```yaml
seo: tabs/seo
```

bleibt unverändert Bestandteil des Article-Blueprints.

Die SEO-Funktionalität aus Ticket 006 soll auch für Blogartikel verwendet werden.

Es soll keine separate SEO-Lösung nur für Artikel aufgebaut werden.

---

# Frontend Rendering

Für jede Article-Komponente soll eine entsprechende Frontend-Ausgabe vorhanden sein.

Die Ausgabe soll sich in die bestehende Architektur des Projekts einfügen.

Kirby-native Block-Snippets bzw. bestehende Rendering-Patterns sollen bevorzugt verwendet werden.

Beispielsweise:

```text
Text
Bild
Galerie
Zitat
Callout
CTA
Trennlinie
Video
```

Die Komponenten müssen in der im Dashboard definierten Reihenfolge ausgegeben werden.

---

# Responsive Verhalten

Alle Article-Komponenten müssen responsive funktionieren.

Insbesondere:

- Bilder dürfen nicht aus dem Content herauslaufen
- Galerien müssen sich an kleinere Viewports anpassen
- Videos müssen responsive dargestellt werden
- lange Texte und Links dürfen das Layout nicht zerstören
- CTA-Komponenten müssen auch auf mobilen Geräten funktionieren

---

# Barrierefreiheit

Bei der Implementierung sollen grundlegende Anforderungen an die Barrierefreiheit berücksichtigt werden.

Insbesondere:

- semantische HTML-Struktur
- korrekte Überschriftenhierarchie
- Alt-Texte für Bilder
- verständliche Linktexte
- Tastaturbedienbarkeit interaktiver Elemente
- externe Inhalte dürfen keine unnötigen Barrieren erzeugen

---

# Bestehende Inhalte / Migration

Vor der Änderung des bestehenden `text`-Feldes muss geprüft werden, ob bereits Blogartikel mit Inhalten in diesem Feld existieren.

Bestehende Inhalte dürfen durch die Umstellung nicht unbeabsichtigt verloren gehen.

Falls eine Migration notwendig ist, soll vor der Umsetzung geprüft werden, wie vorhandene Writer-Inhalte sinnvoll in die neue Block-Struktur übernommen werden können.

Eine relevante Entscheidung hierzu muss in der Decision-Datei dokumentiert werden.

---

# Technische Anforderungen

Native Kirby Blocks sollen bevorzugt verwendet werden.

Vor der Erstellung eigener Blocks soll geprüft werden, welche Kirby Standard-Blocks bereits vorhanden und für die Anforderungen geeignet sind.

Eigene Blocks sollen nur für Komponenten erstellt werden, die mit den bestehenden Kirby Blocks nicht sinnvoll abgebildet werden können.

Die Komponenten sollen so aufgebaut werden, dass sie später auch außerhalb von Blogartikeln wiederverwendet werden können, sofern dies sinnvoll ist.

Bestehende:

- Media-Library-Logik
- SEO-Logik
- Cookie-Consent-Logik
- Frontend-Komponenten
- Design-Patterns

sollen wiederverwendet werden.

Die relevanten Entscheidungen werden dokumentiert unter:

`decisions/009-blog-article-components.md`

---

# Akzeptanzkriterien

## Content

- [ ] Blogartikel können aus mehreren Content-Komponenten aufgebaut werden
- [ ] Komponenten können hinzugefügt werden
- [ ] Komponenten können entfernt werden
- [ ] Komponenten können bearbeitet werden
- [ ] Komponenten können dupliziert werden
- [ ] Reihenfolge der Komponenten kann verändert werden

## Komponenten

- [ ] Text-Komponente steht zur Verfügung
- [ ] Bild-Komponente steht zur Verfügung
- [ ] Galerie-Komponente steht zur Verfügung
- [ ] Zitat-Komponente steht zur Verfügung
- [ ] Hinweis-/Callout-Komponente steht zur Verfügung
- [ ] CTA-/Button-Komponente steht zur Verfügung
- [ ] Trennlinie steht zur Verfügung
- [ ] Video-Komponente steht zur Verfügung

## Media

- [ ] Bilder können aus der bestehenden Media Library ausgewählt werden
- [ ] Local Media wird unterstützt
- [ ] Global Media wird unterstützt
- [ ] Bild-Metadaten werden soweit möglich wiederverwendet
- [ ] Galerien unterstützen mehrere Bilder

## Video & Consent

- [ ] Externe Videos berücksichtigen den bestehenden Cookie Consent
- [ ] Externe Inhalte werden nicht vor der notwendigen Zustimmung geladen
- [ ] Ohne Zustimmung kann ein geeigneter Platzhalter dargestellt werden

## Bestehende Funktionen

- [ ] Excerpt bleibt erhalten
- [ ] Veröffentlichungsdatum bleibt erhalten
- [ ] Cover bleibt erhalten
- [ ] SEO-Tab bleibt erhalten
- [ ] SEO-Logik aus Ticket 006 wird wiederverwendet

## Frontend

- [ ] Alle Komponenten werden im Frontend gerendert
- [ ] Reihenfolge entspricht der Reihenfolge im Kirby Panel
- [ ] Komponenten funktionieren responsive
- [ ] Semantisches HTML wird verwendet

## Migration

- [ ] Bestehende Verwendung des `text`-Writer-Feldes wurde vor der Umstellung geprüft
- [ ] Bestehende Artikelinhalte gehen nicht unbeabsichtigt verloren
- [ ] Eine notwendige Migration wird dokumentiert

## Architektur

- [ ] Native Kirby Blocks werden bevorzugt
- [ ] Bestehende Kirby Blocks werden vor Eigenentwicklungen geprüft
- [ ] Keine unnötige eigene Page-Builder-Logik wird entwickelt
- [ ] Entscheidungen werden in `decisions/009-blog-article-components.md` dokumentiert
