# Ticket 209 – Navigation

## Ziel

Die Navigation soll auf zwei Arten verwaltet werden können:

1. **Automatische Navigation**
    - Die Navigation wird aus der bestehenden Seitenstruktur aufgebaut.
    - Die vorhandene Hierarchie und Seitenstatus-Logik werden verwendet.

2. **Custom Navigation**
    - Eine Navigation kann unabhängig von der Seitenstruktur manuell zusammengestellt werden.
    - Dafür soll im Dashboard ein neuer Reiter **Menü** zur Verfügung stehen.

So kann für einfache Seiten weiterhin die automatische Navigation genutzt werden, während komplexere Projekte eigene Menüs mit individuellen Links und Jump Links erhalten können.

---

## Automatische Navigation

Die bestehende Navigation aus der Seitenstruktur bleibt erhalten.

Die Navigation wird automatisch aus den vorhandenen Seiten erzeugt.

Dabei gelten die bestehenden Regeln aus der Seitenverwaltung.

Insbesondere:

- Public-Seiten können in der Navigation erscheinen
- Unlisted-Seiten erscheinen nicht automatisch in der Navigation
- Draft-Seiten erscheinen nicht in der Navigation
- Unterseiten werden entsprechend der bestehenden Hierarchie berücksichtigt
- die vorhandene Sortierung wird übernommen

Die bestehende Navigation darf durch Ticket 209 nicht unnötig neu implementiert werden.

---

## Custom Navigation

Zusätzlich soll eine manuell gepflegte Navigation möglich sein.

Im Dashboard wird dafür ein neuer Bereich bzw. Reiter angelegt:

`Menü`

Dort kann eine eigene Navigation erstellt und gepflegt werden.

---

# Navigation-Modus

Es soll festgelegt werden können, welcher Navigationsmodus verwendet wird.

Mögliche Werte:

- Automatisch aus Seitenstruktur
- Custom Navigation

Bei **Automatisch aus Seitenstruktur** wird die bestehende Seitenhierarchie verwendet.

Bei **Custom Navigation** wird ausschließlich die im Menü-Bereich definierte Navigation ausgegeben.

---

# Menüeinträge

Eine Custom Navigation besteht aus frei sortierbaren Menüeinträgen.

Ein Menüeintrag kann unterschiedliche Typen besitzen.

---

## Interne Seite

Es kann eine vorhandene Seite der Webseite ausgewählt werden.

Dabei soll die URL automatisch aus der ausgewählten Seite erzeugt werden.

Die URL soll nicht zusätzlich manuell gepflegt werden müssen.

Beispiel:

`Über uns → /ueber-uns`

Wenn sich die URL der Seite später ändert, soll der Menüeintrag weiterhin auf die ausgewählte Seite zeigen.

---

## Externer Link

Es kann eine beliebige externe URL hinterlegt werden.

Felder:

- Bezeichnung
- URL
- optional in neuem Tab öffnen

Beispiel:

`Instagram → https://instagram.com/...`

---

## Jump Link / Anchor

Es soll möglich sein, direkt auf einen Bereich innerhalb einer Seite zu verlinken.

Beispiel:

`#kontakt`

oder:

`/leistungen#photovoltaik`

Ein Jump Link kann entweder:

- auf der aktuellen Seite
- oder auf einer ausgewählten internen Seite

verwendet werden.

Mögliche Felder:

- Bezeichnung
- interne Seite optional
- Anchor / ID

Beispiel:

**Seite:** Startseite  
**Anchor:** `kontakt`

Ergebnis:

`/#kontakt`

---

## Freier Link

Optional soll auch ein vollständig frei definierbarer Link möglich sein.

Felder:

- Bezeichnung
- URL
- optional in neuem Tab öffnen

Dieser Typ kann für Sonderfälle verwendet werden, die nicht sinnvoll über interne Seiten oder Jump Links abgebildet werden können.

---

# Menüstruktur

Custom Menüs sollen ebenfalls Hierarchien unterstützen.

Mindestens sollen folgende Ebenen möglich sein:

- Ebene 1
- Child 1

Damit kann beispielsweise folgende Navigation aufgebaut werden:

- Leistungen
    - Webdesign
    - Entwicklung
    - Beratung
- Unternehmen
    - Über uns
- Kontakt

Die Struktur soll unabhängig von der tatsächlichen Seitenhierarchie sein.

Dadurch kann beispielsweise eine Seite in der Navigation an einer anderen Stelle erscheinen als in der Seitenstruktur.

---

# Reihenfolge

Menüeinträge sollen frei sortiert werden können.

Die Reihenfolge im Dashboard entspricht der Reihenfolge im Frontend.

Unterpunkte sollen innerhalb ihres Parent-Menüpunktes ebenfalls sortiert werden können.

---

# Menüpunkte ohne eigene Zielseite

Es soll möglich sein, einen Menüpunkt nur als Parent bzw. Gruppierung zu verwenden.

Beispiel:

`Leistungen`

ohne eigene Ziel-URL.

Darunter:

- Webdesign
- Entwicklung
- Beratung

Der Parent dient in diesem Fall ausschließlich zum Öffnen des Untermenüs.

---

# Dashboard – Menü

Im Dashboard soll ein neuer Reiter bzw. Bereich:

`Menü`

zur Verfügung stehen.

Dort sollen mindestens folgende Funktionen verfügbar sein:

- Navigationsmodus auswählen
- Menüeintrag hinzufügen
- Menüeintrag bearbeiten
- Menüeintrag löschen
- Reihenfolge ändern
- Unterpunkte anlegen
- Link-Typ auswählen
- interne Seiten auswählen
- externe Links pflegen
- Jump Links pflegen

---

# Vorschau / Verständlichkeit

Im Dashboard soll klar erkennbar sein:

- welcher Link-Typ verwendet wird
- wohin ein Menüpunkt verweist
- welche Einträge Child-Einträge sind
- welche Reihenfolge verwendet wird

Beispiel:

`Leistungen`
`↳ Webdesign — interne Seite`
`↳ Beratung — /leistungen#beratung`
`Instagram — externer Link`

---

# Frontend

Die bestehende Navigation im Frontend soll beide Modi unterstützen.

## Automatischer Modus

Die bestehende Navigation aus der Seitenstruktur wird verwendet.

## Custom Modus

Die Navigation wird aus der manuellen Menü-Konfiguration aufgebaut.

Die Darstellung soll dieselben bestehenden Frontend-Komponenten verwenden, soweit dies sinnvoll ist.

Es soll keine zweite komplett unabhängige Navigationsdarstellung entstehen.

---

# Aktiver Menüpunkt

Interne Seiten sollen weiterhin als aktiv erkannt werden können.

Bei Custom Navigation soll ein Menüpunkt als aktiv markiert werden, wenn:

- die aktuelle Seite dem ausgewählten internen Link entspricht
- oder sich die aktuelle Seite innerhalb des entsprechenden Navigationsbereichs befindet, sofern dies sinnvoll ist

Bei Jump Links muss keine permanente Active-State-Logik erzwungen werden, wenn dies technisch nicht sinnvoll ist.

---

# Seitenstatus

Bei internen Links muss der bestehende Seitenstatus berücksichtigt werden.

Draft-Seiten sollen nicht unbeabsichtigt öffentlich über eine Navigation verlinkt werden können.

Bei Unlisted-Seiten ist eine bewusste Verwendung in einer Custom Navigation möglich, da die Custom Navigation ausdrücklich manuell gepflegt wird.

Falls dies technisch oder fachlich problematisch ist, soll die Entscheidung dokumentiert werden.

---

# Technische Anforderungen

Die bestehende automatische Navigationslogik soll erhalten und wiederverwendet werden.

Custom Navigation soll als zusätzliche Konfiguration umgesetzt werden und nicht die Seitenhierarchie verändern.

Für interne Links sollen nach Möglichkeit Referenzen auf Kirby Pages gespeichert werden und keine fest codierten URLs.

Dadurch sollen Menüeinträge auch bei Änderungen der Seiten-URL stabil bleiben.

Native Kirby-Mechanismen sollen bevorzugt verwendet werden.

Die relevanten Architekturentscheidungen werden dokumentiert unter:

`decisions/209-navigation.md`

Insbesondere soll dokumentiert werden:

- wie der Navigationsmodus gespeichert wird
- wie Custom Menüs gespeichert werden
- wie interne Seiten referenziert werden
- wie Jump Links gespeichert werden
- wie Child-Menüs abgebildet werden
- wie Automatic und Custom Navigation dieselben Frontend-Komponenten verwenden

---

# Akzeptanzkriterien

## Automatische Navigation

- [ ] Die bestehende Navigation aus der Seitenstruktur bleibt erhalten
- [ ] Public-Seiten werden berücksichtigt
- [ ] Draft-Seiten werden ausgeschlossen
- [ ] Unlisted-Seiten werden nicht automatisch ausgegeben
- [ ] bestehende Seitenhierarchie und Sortierung werden verwendet

## Navigation-Modus

- [ ] Zwischen automatischer und Custom Navigation kann gewechselt werden
- [ ] Automatischer Modus verwendet die Seitenstruktur
- [ ] Custom Modus verwendet die manuell gepflegte Navigation

## Dashboard

- [ ] Neuer Bereich bzw. Reiter `Menü` steht zur Verfügung
- [ ] Menüeinträge können angelegt werden
- [ ] Menüeinträge können bearbeitet werden
- [ ] Menüeinträge können gelöscht werden
- [ ] Reihenfolge kann verändert werden
- [ ] Child-Menüpunkte können gepflegt werden

## Link-Typen

- [ ] Interne Seiten können ausgewählt werden
- [ ] Externe Links können hinterlegt werden
- [ ] Jump Links können hinterlegt werden
- [ ] freie Links können bei Bedarf verwendet werden
- [ ] interne Seiten werden nicht ausschließlich über fest gespeicherte URLs referenziert

## Hierarchie

- [ ] Custom Navigation unterstützt Ebene 1
- [ ] Custom Navigation unterstützt Child 1
- [ ] Parent-Menüpunkte ohne eigene Zielseite sind möglich
- [ ] Reihenfolge von Haupt- und Unterpunkten kann gepflegt werden

## Frontend

- [ ] Automatische Navigation wird korrekt ausgegeben
- [ ] Custom Navigation wird korrekt ausgegeben
- [ ] bestehende Navigation-Komponenten werden soweit sinnvoll wiederverwendet
- [ ] interne Links besitzen einen sinnvollen Active State
- [ ] Draft-Seiten werden nicht versehentlich öffentlich verlinkt

## Architektur

- [ ] Seitenstruktur wird durch Custom Navigation nicht verändert
- [ ] Kirby-native Referenzen werden soweit sinnvoll verwendet
- [ ] Entscheidungen werden in `decisions/209-navigation.md` dokumentiert
