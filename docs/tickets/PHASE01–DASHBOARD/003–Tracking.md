# Ticket 003 – Tracking & Cookie Consent

## Ziel

Im Dashboard sollen Tracking-Dienste, zusätzliche Tracking-Skripte und die Cookie-Consent-Einstellungen zentral verwaltet werden können.

Die Tracking-Dienste müssen mit dem bestehenden Cookie Consent verknüpft werden. Nicht notwendige Tracking- und Marketing-Skripte dürfen erst geladen bzw. ausgeführt werden, nachdem der Besucher der entsprechenden Kategorie zugestimmt hat.

---

## Tracking-Codes

### Google Analytics (GA4)

Es soll eine Google Analytics ID hinterlegt werden können.

Beispiel:

`G-0VZTCJR7F2`

Google Analytics wird der Cookie-Kategorie **Analyse & Messung** zugeordnet.

Google Analytics darf erst geladen und ausgeführt werden, wenn der Besucher dieser Kategorie zugestimmt hat.

### Google Tag Manager

Es soll eine Google Tag Manager ID hinterlegt werden können.

Beispiel:

`GTM-XXXXXXX`

Google Tag Manager wird der Cookie-Kategorie **Analyse & Messung** zugeordnet.

Der Google Tag Manager darf erst geladen und ausgeführt werden, wenn der Besucher dieser Kategorie zugestimmt hat.

### Facebook Pixel

Es soll eine Facebook Pixel ID hinterlegt werden können.

Beispiel:

`XXXXXXXXXXXXXXXX`

Facebook Pixel wird der Cookie-Kategorie **Marketing & Werbung** zugeordnet.

Facebook Pixel darf erst geladen und ausgeführt werden, wenn der Besucher dieser Kategorie zugestimmt hat.

---

## Zusätzliche Scripts

Neben den vordefinierten Tracking-Diensten sollen weitere Scripts hinterlegt werden können.

Für jedes zusätzliche Script sollen folgende Angaben möglich sein:

### Name

Ein frei wählbarer Name zur Identifikation des Scripts.

Beispiel:

`Hotjar`

### Position

Es muss ausgewählt werden können, an welcher Stelle das Script eingebunden wird:

- Head
- Body

**Head** bedeutet, dass das Script für den `<head>`-Bereich vorgesehen ist.

**Body** bedeutet, dass das Script direkt nach dem öffnenden `<body>`-Tag eingebunden wird.

### Consent-Kategorie

Jedes zusätzliche Script muss einer Cookie-Consent-Kategorie zugeordnet werden können:

- Funktionalität
- Erfahrung / Externe Inhalte
- Analyse & Messung
- Marketing & Werbung

Das Script darf nur ausgeführt werden, wenn die entsprechende Kategorie vom Besucher akzeptiert wurde.

### Script / Code

Es soll ein Feld zur Eingabe des eigentlichen Script-Codes geben.

### Status

Ein Script kann aktiviert oder deaktiviert werden.

Deaktivierte Scripts dürfen unabhängig vom Consent nicht ausgeführt werden.

---

## Cookie Consent

### Technische Grundlage

Für den Cookie Consent wird das bestehende Kirby-Plugin `zephir/kirby-cookieconsent` verwendet:

https://github.com/zephir/kirby-cookieconsent

Die bestehende Funktionsweise und API des Plugins soll verwendet werden.

Es soll keine zusätzliche oder parallele eigene Cookie-Consent-Lösung entwickelt werden.

---

## Cookie Consent aktivieren

Der Cookie Consent kann über das Dashboard aktiviert oder deaktiviert werden.

Bei aktiviertem Cookie Consent werden die entsprechenden Tracking-Dienste und zusätzlichen Scripts abhängig von der Zustimmung des Besuchers geladen.

---

## Seiteninteraktion sperren

Es soll eine Einstellung geben, mit der die Interaktion mit der Webseite bis zur Auswahl im Cookie Consent gesperrt werden kann.

Ist diese Option aktiviert, muss der Besucher zunächst eine Entscheidung im Cookie Consent treffen, bevor er mit der Webseite interagieren kann.

---

## Revision

Für den Cookie Consent soll eine Revision gepflegt werden können.

Wird die Revision erhöht, muss von bestehenden Besuchern erneut eine Einwilligung eingeholt werden.

Dies kann beispielsweise notwendig sein, wenn:

- sich die Datenschutzerklärung ändert
- neue Tracking-Dienste hinzukommen
- neue Cookie-Kategorien verwendet werden
- sich die Verarbeitung bestehender Dienste wesentlich ändert

---

## Aktive Kategorien

Folgende Cookie-Consent-Kategorien sollen zur Verfügung stehen:

- Funktionalität
- Erfahrung / Externe Inhalte
- Analyse & Messung
- Marketing & Werbung

Die Kategorien sollen über das Dashboard aktiviert bzw. deaktiviert werden können.

Tracking-Dienste und zusätzliche Scripts dürfen nur ausgeführt werden, wenn die dazugehörige Kategorie aktiv ist und – soweit erforderlich – vom Besucher akzeptiert wurde.

---

## Datenschutz / DSGVO

Die Tracking-Integration soll unter Berücksichtigung der Anforderungen der DSGVO umgesetzt werden.

Nicht notwendige Tracking-Technologien dürfen nicht bereits beim initialen Seitenaufruf ausgeführt werden.

Das bedeutet insbesondere:

- Google Analytics wird vor der Zustimmung nicht initialisiert.
- Google Tag Manager wird vor der Zustimmung nicht initialisiert.
- Facebook Pixel wird vor der Zustimmung nicht initialisiert.
- Zusätzliche Analyse- und Marketing-Scripts werden vor der Zustimmung nicht ausgeführt.
- Eine Ablehnung des Consent muss technisch berücksichtigt werden.
- Tracking-Skripte dürfen nicht lediglich nachträglich deaktiviert werden.
- Die entsprechenden externen Ressourcen sollen vor der notwendigen Zustimmung gar nicht erst geladen werden.
- Bei einem Widerruf dürfen zukünftig keine Scripts der entsprechenden Kategorie mehr ausgeführt werden.

Technisch notwendige Funktionen dürfen ohne vorherige Zustimmung nur ausgeführt werden, wenn sie tatsächlich für den Betrieb der Webseite erforderlich sind.

Die Implementierung soll sich an den vorgesehenen Mechanismen von `zephir/kirby-cookieconsent` orientieren.

---

## Akzeptanzkriterien

### Tracking

- [ ] Google Analytics ID kann hinterlegt, geändert und entfernt werden
- [ ] Google Tag Manager ID kann hinterlegt, geändert und entfernt werden
- [ ] Facebook Pixel ID kann hinterlegt, geändert und entfernt werden
- [ ] Google Analytics ist der Kategorie **Analyse & Messung** zugeordnet
- [ ] Google Tag Manager ist der Kategorie **Analyse & Messung** zugeordnet
- [ ] Facebook Pixel ist der Kategorie **Marketing & Werbung** zugeordnet

### Zusätzliche Scripts

- [ ] Zusätzliche Scripts können angelegt werden
- [ ] Scripts können einen Namen erhalten
- [ ] Head oder Body kann als Position ausgewählt werden
- [ ] Scripts können einer Consent-Kategorie zugeordnet werden
- [ ] Script-Code kann hinterlegt werden
- [ ] Scripts können aktiviert und deaktiviert werden
- [ ] Scripts können bearbeitet werden
- [ ] Scripts können entfernt werden

### Cookie Consent

- [ ] `zephir/kirby-cookieconsent` wird für die Consent-Verwaltung verwendet
- [ ] Es wird keine parallele eigene Consent-Lösung aufgebaut
- [ ] Cookie Consent kann aktiviert und deaktiviert werden
- [ ] Seiteninteraktion kann bis zur Consent-Auswahl gesperrt werden
- [ ] Eine Consent-Revision kann festgelegt werden
- [ ] Eine Änderung der Revision fordert erneut eine Zustimmung an
- [ ] Cookie-Kategorien können aktiviert und deaktiviert werden

### Consent & Datenschutz

- [ ] Google Analytics wird vor der notwendigen Zustimmung nicht ausgeführt
- [ ] Google Tag Manager wird vor der notwendigen Zustimmung nicht ausgeführt
- [ ] Facebook Pixel wird vor der notwendigen Zustimmung nicht ausgeführt
- [ ] Zusätzliche Scripts werden vor Zustimmung zur entsprechenden Kategorie nicht ausgeführt
- [ ] Externe Tracking-Ressourcen werden nicht bereits vor der Zustimmung geladen
- [ ] Eine Ablehnung wird technisch berücksichtigt
- [ ] Ein Widerruf wird für zukünftige Seitenaufrufe bzw. Script-Ausführungen berücksichtigt
- [ ] Tracking wird nicht bereits vor dem Consent initialisiert
