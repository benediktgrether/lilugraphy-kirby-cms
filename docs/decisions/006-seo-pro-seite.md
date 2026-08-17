# Decisions – Ticket 006 – SEO pro Seite

## Entscheidung: Erweiterung der Resolver aus Ticket 004 statt eigener Seitenlogik

**Kontext**

Das Ticket verlangt ausdrücklich, die bestehende SEO-Implementierung
wiederzuverwenden und keine zweite, unabhängige Logik für einzelne Seiten
aufzubauen.

**Entscheidung**

Die Page-Methods aus `site/plugins/seo/index.php` bleiben die einzige Stelle,
an der SEO-Werte aufgelöst werden. Ergänzt wurden lediglich
`seoGeneratedTitle()`, `seoCanonicalUrl()`, `seoRobots()` und `seoImagePool()`.

**Begründung**

Die in Ticket 004 gebauten Ketten lasen die Seitenfelder `seoTitle`,
`seoDescription`, `socialTitle`, `socialDescription` und `socialImage` bereits
optional über `content()->has()`. Dieses Ticket musste sie deshalb nur noch im
Blueprint anlegen – an `seoMetaTitle()`, `seoMetaDescription()`,
`seoSocialTitle()`, `seoSocialDescription()` und `seoSocialImage()` war keine
Zeile zu ändern. Die in Ticket 004 dokumentierte Vorbereitung hat sich damit
ausgezahlt.

**Alternativen**

Eine eigene Auflösung im SEO-Tab bzw. in den Snippets. Verworfen: vom Ticket
untersagt und würde zwangsläufig auseinanderlaufen.

**Auswirkungen**

`seoMetaTitle()` delegiert den generierten Teil jetzt an
`seoGeneratedTitle()`. Das war nötig, damit die Vorschau den Fallback anzeigen
kann, ohne ihn nachzubauen: `seoMetaTitle()` würde bei gefülltem Feld den
individuellen Wert liefern, gefragt ist dort aber der Wert *ohne* ihn.

---

## Entscheidung: Vorschau als Panel-Feld in reinem JavaScript

**Kontext**

Das Ticket fordert eine Suchmaschinen- und eine Social-Media-Vorschau, die sich
direkt aktualisiert, während SEO-Titel oder Meta Description bearbeitet werden.
Ein `info`-Feld kann das nicht: es wird serverseitig gerendert und aktualisiert
sich erst nach dem Speichern.

**Entscheidung**

Ein eigener Feldtyp `seoPreview`, bestehend aus

- einer PHP-Definition im SEO-Plugin, die die **Fallbacks serverseitig** über
  dieselben Methoden auflöst, die auch das Frontend nutzt, und
- einer Vue-Komponente in `site/plugins/seo/index.js`, die die Werte der
  Nachbarfelder darüberlegt.

Kein Build-Schritt: Kirby bündelt `index.js` und `index.css` jedes Plugins
automatisch nach `/media/plugins/index.js` bzw. `index.css`. Das entspricht dem
bereits im Projekt vorhandenen Muster von `kirby-outreach`.

**Begründung**

- Die Vorschau kann nicht von der tatsächlichen Ausgabe abweichen, weil ihre
  Fallbacks aus `seoGeneratedTitle()`, `seoFallbackDescription()` und
  `seoOgImage()` stammen und nicht im JavaScript nachgebaut werden.
- `kirbyup` oder ein zusätzlicher Vite-Einstiegspunkt wäre eine neue
  Abhängigkeit für eine einzelne Komponente.

**Alternativen**

- `info`-Feld mit serverseitig gerendertem Markup. Verworfen: nicht live.
- Eigene Panel-Area. Verworfen: die Vorschau gehört neben die Felder.

**Auswirkungen**

Änderungen an der Komponente wirken sofort, es muss nichts gebaut werden. Der
Panel-Cache wird über den Query-String der Bundle-URL invalidiert.

---

## Entscheidung: Formularwerte über die Elternkette lesen

**Kontext**

Kirby reicht die Werte der Nachbarfelder nicht als dokumentierte API an ein
einzelnes Feld durch. `panel.content` bietet nur `update()`, `hasDiff()` und
`isLocked()`.

**Entscheidung**

Die Komponente läuft die `$parent`-Kette bis zu einer Komponente hoch, deren
`value` ein Objekt mit `seotitle` bzw. `seodescription` ist, und liest die Werte
von dort. Findet sie keine, bleibt sie bei den Serverwerten.

**Begründung**

Im Panel-Bundle ist belegt, dass `k-fieldset` genau dieses Wertobjekt hält
(`value: {type: Object}`) und es in `onInput()` per `this.$set()` mutiert – die
Werte sind damit reaktiv, die Vorschau aktualisiert sich ohne eigenes
Event-Handling. Die Kette bis dorthin ist kurz
(`seoPreview → k-column → k-grid → k-fieldset`), abgesichert ist sie auf zehn
Ebenen.

**Alternativen**

- Werte per DOM aus `[name="…"]` lesen. Verworfen: bricht bei jedem Feldtyp, der
  kein natives Input rendert.
- Auf die Live-Aktualisierung verzichten. Verworfen: explizite Anforderung.

**Auswirkungen und Risiko**

Es handelt sich um internes Panel-Verhalten, nicht um eine zugesicherte API.
Sollte sich die Komponentenstruktur in einer künftigen Kirby-Version ändern,
**bricht die Vorschau nicht**, sondern fällt auf die serverseitig aufgelösten
Werte zurück – sie ist dann nicht mehr live, aber weiterhin korrekt.

---

## Entscheidung: Entwürfe erzwingen `noindex, nofollow`

**Kontext**

Das Ticket verlangt, den Seitenstatus zu berücksichtigen und die Statuslogik aus
Ticket 001 nicht parallel neu zu implementieren.

**Entscheidung**

`seoRobots()` liefert für Entwürfe immer `noindex, nofollow` – unabhängig von
den Feldern „Suchmaschinen erlauben" und „Links folgen". Ungelistete und
veröffentlichte Seiten verwenden die Feldeinstellungen.

**Begründung**

- Entwürfe sind öffentlich nicht erreichbar, aber über den Vorschau-Link des
  Panels ausgelieferbar. Ohne die Sperre könnte ein geteilter Vorschau-Link
  indexiert werden.
- Ungelistete Seiten sind bewusst öffentlich erreichbar – im Projekt sind das
  Impressum und Datenschutz, die indexiert werden **sollen**. Sie deshalb
  automatisch auf `noindex` zu setzen wäre falsch.
- Die Unterscheidung nutzt `$page->isDraft()`, also den Status aus Ticket 001,
  statt eines zweiten Kennzeichens.

**Alternativen**

- Auch ungelistete Seiten auf `noindex`. Verworfen, siehe oben.
- Nur die Felder auswerten. Verworfen: ein Entwurf mit „Index" wäre
  widersprüchlich.

**Auswirkungen**

Das `<meta name="robots">` wird nur ausgegeben, wenn es etwas einschränkt. Ein
`index, follow` ist der Standard und muss nicht ausgesprochen werden; das hält
den `<head>` frei von Rauschen und macht die Ausgabe eindeutig prüfbar.

---

## Entscheidung: `og:url` folgt der Canonical URL

**Kontext**

Ticket 004 legte fest, dass Canonical und `og:url` auf die tatsächliche URL der
Seite zeigen. Ticket 006 führt eine überschreibbare Canonical URL ein.

**Entscheidung**

`og:url` verwendet dieselbe wirksame Canonical wie `<link rel="canonical">`.

**Begründung**

Zeigten beide auf unterschiedliche Adressen, würden Suchmaschinen und soziale
Netzwerke verschiedene Seiten als maßgeblich behandeln – genau das soll eine
Canonical verhindern. Yoast verhält sich ebenso.

**Alternativen**

`og:url` fest auf `$page->url()`. Verworfen, siehe oben.

**Auswirkungen**

Ohne individuelle Canonical bleibt das Verhalten identisch zu Ticket 004.

---

## Entscheidung: SEO-Tab für alle inhaltlichen Seiten, nicht für Systemseiten

**Kontext**

Bisher hatten nur `default` und `home` einen SEO-Tab. Das Ticket verlangt ihn
für jede bearbeitbare Seite.

**Entscheidung**

Ergänzt bei `article`, `blog`, `recruiting` und `job`. Dafür wurden `blog.yml`
(von `sections` auf `tabs`) und `job.yml` (von `fields` auf `tabs`) umgebaut.

Bewusst **nicht** ergänzt: `popup`, `popups`, `shared-media` sowie `leads` und
`campaigns` aus dem Outreach-Plugin.

**Begründung**

Die ausgenommenen Blueprints beschreiben keine öffentlichen Inhaltsseiten:
Popups werden in andere Seiten eingebettet, ihre Seite dient nur der Vorschau
für angemeldete Benutzer; die übrigen sind Container, die im Frontend
umgeleitet werden bzw. gar nicht existieren. Ein SEO-Tab dort wäre irreführend.

**Alternativen**

SEO-Tab wirklich überall. Verworfen: Felder ohne Wirkung suggerieren eine
Funktion, die es nicht gibt.

**Auswirkungen**

Neue Seiten-Templates müssen den Tab künftig selbst einbinden
(`seo: tabs/seo`). Der Blueprint heißt weiterhin `tabs/seo.yml` – der globale
SEO-Tab des Dashboards liegt getrennt davon in `tabs/seo-settings.yml`
(siehe Ticket 004).

---

## Entscheidung: Social Image aus Seite und Mediathek wählbar

**Kontext**

Das Social Image soll ausgewählt, hochgeladen, geändert und entfernt werden
können. Im Projekt existieren zwei Ablageorte: die Dateien der Seite selbst und
die zentrale Seite `shared-media`.

**Entscheidung**

Neue Page-Method `seoImagePool()` liefert beide Quellen zusammen, das Feld nutzt
sie als `query`. Uploads landen mit dem Datei-Blueprint `og-image` aus
Ticket 004 bei der jeweiligen Seite.

**Begründung**

Eine Query-Sprache-Verkettung zweier Sammlungen ist im Blueprint nicht
ausdrückbar; eine Model-Method ist der im Projekt bereits etablierte Weg
(vgl. `site.popupTargetPages` aus Ticket 005). Durch die Wiederverwendung des
`og-image`-Blueprints gelten dieselben MIME-Regeln wie beim globalen Bild.

**Alternativen**

Nur `page.files` oder nur `shared-media`. Verworfen: schränkt die Redaktion ohne
Grund ein.

**Auswirkungen**

Das Entfernen löst wie bei Logo und Favicon aus Ticket 002 nur die Verknüpfung;
die Datei bleibt erhalten und der globale Fallback greift wieder.
