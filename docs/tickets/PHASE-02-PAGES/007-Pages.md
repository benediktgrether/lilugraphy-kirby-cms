# Ticket 007 – Subpages & Navigation

## Ziel

In der Seitenverwaltung sollen Seiten als Unterseiten anderer Seiten angelegt werden können.

Die Navigation der Webseite soll Unterseiten bis zur ersten Kind-Ebene anzeigen.

Damit soll eine einfache hierarchische Seitenstruktur möglich sein.

Beispiel:

- Leistungen
    - Webdesign
    - Entwicklung
    - Beratung
- Über uns
- Kontakt

---

## Subpages

Eine bestehende Seite soll als übergeordnete Seite für weitere Seiten verwendet werden können.

Beim Erstellen oder Bearbeiten einer Seite soll festgelegt werden können, ob die Seite:

- eine Hauptseite ist
- oder einer bestehenden Seite untergeordnet wird

---

## Parent-Seite auswählen

Für eine Unterseite soll eine übergeordnete Seite ausgewählt werden können.

Beispiel:

**Parent:**  
`Leistungen`

**Unterseite:**  
`Webdesign`

Die daraus entstehende Seitenstruktur soll der bestehenden Kirby-Seitenhierarchie entsprechen.

Native Kirby-Mechanismen für Parent-/Child-Pages sollen bevorzugt verwendet werden.

Es soll keine eigene parallele Hierarchie aufgebaut werden, wenn Kirby diese bereits bereitstellt.

---

## Seitenübersicht

Die Hierarchie soll auch in der Seitenverwaltung erkennbar sein.

Unterseiten sollen ihrer Parent-Seite visuell zugeordnet dargestellt werden.

Beispiel:

`Leistungen`  
`↳ Webdesign`  
`↳ Entwicklung`  
`↳ Beratung`

Es muss klar erkennbar sein, welche Seiten Hauptseiten und welche Unterseiten sind.

---

## Seite als Unterseite anlegen

Beim Erstellen einer neuen Seite soll optional eine Parent-Seite ausgewählt werden können.

Wird keine Parent-Seite ausgewählt, wird die Seite auf der obersten Ebene angelegt.

Wird eine Parent-Seite ausgewählt, wird die neue Seite als Child dieser Seite angelegt.

---

## Parent ändern

Bei einer bestehenden Seite soll die Parent-Seite geändert werden können.

Dadurch kann eine Seite beispielsweise von:

`Leistungen → Webdesign`

nach:

`Unternehmen → Webdesign`

verschoben werden.

Die bestehende Kirby-Struktur und die daraus resultierende URL müssen dabei korrekt aktualisiert werden.

---

## URLs

Die URL einer Unterseite soll die Seitenhierarchie widerspiegeln.

Beispiel:

Parent:

`/leistungen`

Child:

`/leistungen/webdesign`

Wird eine Seite zu einer anderen Parent-Seite verschoben, muss sich die URL entsprechend ändern.

---

# Navigation

Die Hauptnavigation soll die Seitenhierarchie berücksichtigen.

Es sollen maximal zwei Ebenen dargestellt werden:

- Hauptnavigation
- Child 1

Weitere Unterebenen werden nicht in der Hauptnavigation angezeigt.

---

## Beispiel

Folgende Seitenstruktur:

- Leistungen
    - Webdesign
        - Landingpages
    - Entwicklung
- Unternehmen
    - Über uns
- Kontakt

soll in der Navigation dargestellt werden als:

- Leistungen
    - Webdesign
    - Entwicklung
- Unternehmen
    - Über uns
- Kontakt

`Landingpages` wird nicht dargestellt, da es sich bereits um eine zweite Child-Ebene handelt.

---

## Navigation und Seitenstatus

Die bestehende Seitenstatus-Logik muss berücksichtigt werden.

### Public

Public-Seiten dürfen in der Navigation angezeigt werden.

### Unlisted

Unlisted-Seiten dürfen über ihre URL erreichbar sein, sollen jedoch nicht automatisch in der Navigation erscheinen.

### Draft

Draft-Seiten dürfen nicht in der öffentlichen Navigation erscheinen.

Dies gilt sowohl für Hauptseiten als auch für Unterseiten.

---

## Verhalten bei nicht sichtbarer Parent-Seite

Wenn eine Parent-Seite nicht in der Navigation dargestellt wird, dürfen ihre Child-Seiten nicht automatisch als Hauptnavigationseinträge erscheinen.

Beispiel:

`Leistungen` ist Unlisted.

Darunter:

`Webdesign` ist Public.

Dann soll `Webdesign` nicht automatisch auf die erste Navigationsebene hochgezogen werden.

Die bestehende Seitenhierarchie bleibt erhalten.

---

## Reihenfolge

Die Reihenfolge der Seiten und Unterseiten soll der bestehenden Kirby-Sortierung entsprechen.

Unterseiten sollen innerhalb ihrer Parent-Seite sortiert werden können, sofern die bestehende Seitenverwaltung dies unterstützt.

Die Navigation soll diese Reihenfolge übernehmen.

---

## Navigation im Frontend

Die bestehende Navigation im Frontend soll erweitert werden.

Wenn eine Hauptseite sichtbare Child-Seiten besitzt, sollen diese als Untermenü dargestellt werden.

Die konkrete Darstellung soll sich in das bestehende Frontend und die vorhandenen Navigations-Patterns einfügen.

Es soll keine zweite unabhängige Navigation aufgebaut werden.

---

## Technische Anforderungen

Die native Seitenhierarchie von Kirby soll verwendet werden.

Vorhandene Funktionen aus Ticket 001 – Seiten sollen erweitert und wiederverwendet werden.

Insbesondere sollen bestehende Logiken für:

- Seitenstatus
- Seitenverwaltung
- URLs
- Sortierung

nicht dupliziert werden.

Die Navigation soll dynamisch aus der tatsächlichen Seitenstruktur erzeugt werden.

Keine Seiten oder Unterseiten sollen fest im Template hinterlegt werden.

---

# Akzeptanzkriterien

## Subpages

- [ ] Seiten können als Hauptseite angelegt werden
- [ ] Seiten können als Unterseite einer bestehenden Seite angelegt werden
- [ ] Eine Parent-Seite kann ausgewählt werden
- [ ] Die Seitenhierarchie ist im Dashboard erkennbar
- [ ] Die Parent-Seite einer bestehenden Seite kann geändert werden
- [ ] Kirby-native Parent-/Child-Strukturen werden verwendet
- [ ] URLs von Unterseiten bilden die Hierarchie korrekt ab

## Navigation

- [ ] Hauptseiten werden in der Navigation dargestellt
- [ ] Child-Seiten der ersten Ebene werden als Untermenü dargestellt
- [ ] Tiefere Child-Ebenen werden nicht in der Hauptnavigation angezeigt
- [ ] Public-Seiten werden berücksichtigt
- [ ] Unlisted-Seiten werden nicht automatisch in der Navigation angezeigt
- [ ] Draft-Seiten werden nicht in der Navigation angezeigt
- [ ] Children einer ausgeblendeten Parent-Seite werden nicht automatisch hochgezogen
- [ ] Die bestehende Kirby-Sortierung wird in der Navigation übernommen
- [ ] Die Navigation wird dynamisch aus der Seitenstruktur erzeugt
- [ ] Es wird keine parallele Navigationslogik aufgebaut
