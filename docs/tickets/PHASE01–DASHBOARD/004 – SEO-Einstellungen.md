# Ticket 004 – SEO Einstellungen

## Ziel

Im Dashboard sollen die grundlegenden, seitenweiten SEO-Einstellungen der Webseite gepflegt werden können.

Die Einstellungen sollen sich funktional an den grundlegenden SEO- und Social-Media-Einstellungen von **Yoast SEO für WordPress** orientieren.

Die hier gepflegten Werte dienen als globale Standardwerte.

Einzelne Seiten sollen später eigene SEO-Einstellungen besitzen können und damit die globalen Standardwerte überschreiben.

---

## Allgemeine SEO-Einstellungen

### Website-Name

Es soll ein Website-Name hinterlegt werden können.

Dieser wird als globaler Name der Webseite für SEO-Metadaten verwendet.

Falls bereits ein Firmenname aus den allgemeinen Einstellungen vorhanden ist, kann dieser als Standardwert verwendet werden.

### Alternativer Website-Name

Optional soll ein alternativer bzw. kürzerer Website-Name hinterlegt werden können.

Beispiel:

**Unternehmensname:**  
Musterfirma Elektrotechnik GmbH

**Alternativer Name:**  
Musterfirma

### Standard SEO-Titel

Es soll ein Standard für die Generierung des SEO-Titels definiert werden können.

Dabei sollen Variablen verwendet werden können, beispielsweise:

- Seitentitel
- Website-Name

Beispiel:

`Seitentitel | Website-Name`

### Titel-Trennzeichen

Das Trennzeichen zwischen Seitentitel und Website-Name soll festgelegt werden können.

Beispiele:

- `|`
- `-`
- `•`

### Standard Meta Description

Es soll eine globale Meta Description als Fallback hinterlegt werden können.

Diese wird verwendet, wenn für eine Seite keine individuelle Meta Description hinterlegt wurde.

---

## Open Graph / Social Media

Für das Teilen von Seiten über soziale Netzwerke sollen globale Open-Graph-Einstellungen gepflegt werden können.

### Open Graph aktivieren

Die Ausgabe von Open-Graph-Metadaten soll aktiviert bzw. deaktiviert werden können.

Bei aktivierter Funktion sollen die notwendigen Open-Graph-Metadaten automatisch im `<head>` der Webseite ausgegeben werden.

Dazu gehören insbesondere:

- `og:title`
- `og:description`
- `og:image`
- `og:url`
- `og:type`
- `og:site_name`
- `og:locale`

### Standard Social Title

Es soll optional ein Standardtitel für Social-Media-Vorschauen hinterlegt werden können.

Wenn kein eigener Social Title vorhanden ist, soll auf den normalen SEO-Titel zurückgegriffen werden.

### Standard Social Description

Es soll optional eine Standardbeschreibung für Social-Media-Vorschauen hinterlegt werden können.

Wenn keine eigene Social Description vorhanden ist, soll auf die Meta Description zurückgegriffen werden.

### Standard Open Graph Bild

Es soll ein globales Open-Graph-Bild hochgeladen werden können.

Dieses Bild dient als Fallback, wenn für eine einzelne Seite kein eigenes Social-/Open-Graph-Bild hinterlegt wurde.

Das Bild soll:

- hochgeladen werden können
- ausgetauscht werden können
- entfernt werden können
- mit einer Vorschau angezeigt werden

---

## X / Twitter Cards

Zusätzlich zu Open Graph sollen die entsprechenden Metadaten für X / Twitter Cards ausgegeben werden können.

Die Funktion soll aktiviert bzw. deaktiviert werden können.

Standardmäßig soll eine große Bildvorschau verwendet werden, sofern ein geeignetes Social Image vorhanden ist.

Die Werte sollen nach Möglichkeit auf den vorhandenen Social-/Open-Graph-Daten basieren, damit Titel, Beschreibung und Bild nicht doppelt gepflegt werden müssen.

---

## Unternehmen / Site Representation

Die Webseite soll für Suchmaschinen als Unternehmen beschrieben werden können.

Dabei sollen Informationen aus den bereits vorhandenen allgemeinen Einstellungen wiederverwendet werden, soweit diese vorhanden sind.

Dazu gehören beispielsweise:

- Firmenname
- Logo
- URL der Webseite

Zusätzlich sollen Links zu offiziellen Social-Media-Profilen hinterlegt werden können.

Beispiele:

- Facebook
- Instagram
- LinkedIn
- YouTube
- X
- weitere Profile

Diese Informationen können für strukturierte Daten und die Repräsentation des Unternehmens gegenüber Suchmaschinen verwendet werden.

---

## Fallback-Logik

Für SEO- und Social-Media-Daten soll eine klare Fallback-Logik verwendet werden.

### SEO-Titel

1. Individueller SEO-Titel der Seite
2. Generierter Titel aus Seitentitel und Website-Name
3. Website-Name

### Meta Description

1. Individuelle Meta Description der Seite
2. Globale Meta Description

### Social Title

1. Individueller Social Title der Seite
2. Individueller SEO-Titel der Seite
3. Generierter SEO-Titel

### Social Description

1. Individuelle Social Description der Seite
2. Individuelle Meta Description der Seite
3. Globale Meta Description

### Social Image

1. Individuelles Social Image der Seite
2. Globales Open-Graph-Bild
3. Falls sinnvoll vorhandenes Standard-/Website-Bild

---

## Technische Anforderungen

Die SEO-Metadaten sollen serverseitig im `<head>` der jeweiligen Seite ausgegeben werden.

Es sollen keine doppelten SEO- oder Open-Graph-Meta-Tags erzeugt werden.

Canonical URLs und Open-Graph-URLs sollen auf die tatsächliche öffentliche URL der jeweiligen Seite zeigen.

Die vorhandenen Daten aus den allgemeinen Einstellungen sollen wiederverwendet werden, anstatt dieselben Informationen mehrfach pflegen zu müssen.

Die Implementierung soll so aufgebaut sein, dass später individuelle SEO-Einstellungen pro Seite ergänzt werden können.

---

## Akzeptanzkriterien

### Allgemeine SEO-Einstellungen

- [ ] Website-Name kann gepflegt werden
- [ ] Alternativer Website-Name kann gepflegt werden
- [ ] Standard SEO-Titel kann definiert werden
- [ ] Titel-Trennzeichen kann festgelegt werden
- [ ] Globale Meta Description kann gepflegt werden

### Open Graph

- [ ] Open Graph kann aktiviert und deaktiviert werden
- [ ] `og:title` wird korrekt ausgegeben
- [ ] `og:description` wird korrekt ausgegeben
- [ ] `og:image` wird korrekt ausgegeben
- [ ] `og:url` wird korrekt ausgegeben
- [ ] `og:type` wird korrekt ausgegeben
- [ ] `og:site_name` wird korrekt ausgegeben
- [ ] `og:locale` wird korrekt ausgegeben
- [ ] Ein globales Open-Graph-Bild kann hochgeladen werden
- [ ] Das Open-Graph-Bild kann geändert und entfernt werden

### Social Media

- [ ] Standard Social Title kann gepflegt werden
- [ ] Standard Social Description kann gepflegt werden
- [ ] X / Twitter Card Metadaten können aktiviert und deaktiviert werden
- [ ] Bestehende Open-Graph-Daten werden soweit möglich für X / Twitter wiederverwendet

### Unternehmen

- [ ] Vorhandener Firmenname wird aus den allgemeinen Einstellungen übernommen
- [ ] Vorhandenes Logo kann für SEO/strukturierte Daten verwendet werden
- [ ] Social-Media-Profile können hinterlegt werden
- [ ] Unternehmensinformationen werden für strukturierte Daten vorbereitet bzw. ausgegeben

### Fallbacks

- [ ] Fehlende individuelle SEO-Daten verwenden die globalen Standardwerte
- [ ] Fehlender Social Title verwendet den SEO-Titel
- [ ] Fehlende Social Description verwendet die Meta Description
- [ ] Fehlendes Social Image verwendet das globale Open-Graph-Bild
- [ ] Es werden keine doppelten Meta-Tags erzeugt
