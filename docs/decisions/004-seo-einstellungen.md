# Decisions – Ticket 004 – SEO Einstellungen

## Entscheidung: Auflösungslogik als Page-/Site-Methods in einem eigenen Plugin

**Kontext**

Das Ticket gibt für Titel, Description, Social Title, Social Description und
Social Image je eine mehrstufige Fallback-Kette vor. Diese Ketten werden an
mehreren Stellen gebraucht (Title-Tag, Meta-Description, Open Graph, X/Twitter,
später strukturierte Daten pro Seite) und dürfen nicht in den Snippets
dupliziert werden.

**Entscheidung**

Neues Plugin `site/plugins/seo/index.php` mit Page-Methods
(`seoMetaTitle`, `seoMetaDescription`, `seoSocialTitle`, `seoSocialDescription`,
`seoSocialImage`, `seoOgType`) und Site-Methods (`seoName`, `seoAlternateName`,
`seoSeparator`, `seoTitlePattern`, `seoFallbackDescription`, `seoOgIsEnabled`,
`seoTwitterIsEnabled`, `seoLocale`, `seoLanguageCode`, `seoOrganization`).
Die Snippets enthalten ausschließlich Markup.

**Begründung**

- Gleiches Muster wie in Ticket 003: geteilte, sicherheits- bzw.
  korrektheitsrelevante Logik lebt in Methoden, nicht in Templates.
- Erfüllt die technische Anforderung „so aufgebaut, dass später individuelle
  SEO-Einstellungen pro Seite ergänzt werden können": die Ketten fragen bereits
  jetzt optionale Seitenfelder ab.

**Alternativen**

Logik direkt in den Snippets. Verworfen: die Fallback-Ketten wären dreifach
vorhanden und würden auseinanderlaufen.

**Auswirkungen**

Es gilt weiterhin die Regel aus Ticket 003: eine Model-Method darf nicht so
heißen wie das Content-Feld, das sie liest. Deshalb `seoMetaTitle()` neben dem
Seitenfeld `seoTitle` und `seoName()` neben dem Site-Feld `seoSiteName`. Der
Zugriff auf optionale Felder läuft über `content()->has()`, damit Seiten ohne
SEO-Tab keinen Fehler erzeugen.

---

## Entscheidung: Blueprint-Datei heißt `tabs/seo-settings.yml`

**Kontext**

Es existiert bereits `site/blueprints/tabs/seo.yml` – der SEO-Tab für einzelne
Seiten, eingebunden von `pages/default.yml` und `pages/home.yml`.

**Entscheidung**

Der globale SEO-Tab des Dashboards liegt in `tabs/seo-settings.yml`, eingehängt
als `seo: tabs/seo-settings`.

**Begründung**

Kirby-Blueprints haben einen globalen Namensraum. Ein zweites `tabs/seo.yml`
hätte den bestehenden Seiten-Tab überschrieben und die Seiten-SEO-Felder still
entfernt.

**Alternativen**

Den bestehenden Seiten-Tab umbenennen. Verworfen: Änderung an bereits
ausgelieferten Seiten-Blueprints ohne fachlichen Grund.

**Auswirkungen**

Bei künftigen Tabs immer prüfen, ob der Blueprint-Name schon vergeben ist.

---

## Entscheidung: Seiten-SEO-Felder werden nicht erweitert

**Kontext**

Die Fallback-Ketten nennen individuelle Social-Felder pro Seite
(`socialTitle`, `socialDescription`, `socialImage`). Das Ticket stellt aber
klar, dass eigene SEO-Einstellungen pro Seite **später** kommen.

**Entscheidung**

Die Seiten-Blueprints bleiben unverändert. Die Resolver lesen die Felder
`socialTitle`, `socialDescription`, `socialImage` und `cover` optional – sind
sie nicht im Blueprint definiert, wird die Stufe einfach übersprungen. Die
bereits vorhandenen Felder `seoTitle` und `seoDescription` aus `tabs/seo.yml`
werden ausgewertet.

**Begründung**

Keine Felder anlegen, die das Ticket ausdrücklich einem späteren Schritt
zuordnet – und trotzdem die geforderte Fallback-Logik vollständig
implementieren. Das spätere Ticket muss dann nur noch Felder ins Blueprint
schreiben, kein PHP anfassen.

**Alternativen**

Social-Felder jetzt schon in `tabs/seo.yml` ergänzen. Verworfen: Vorgriff auf
ein späteres Ticket.

**Auswirkungen**

Die Akzeptanzkriterien zu den Fallbacks sind über die globalen Werte und die
vorhandenen Seitenfelder `seoTitle`/`seoDescription` nachweisbar.

---

## Entscheidung: Titel-Template mit Yoast-artigen Platzhaltern

**Kontext**

Der Standard-SEO-Titel soll Variablen enthalten können. Das Ticket verweist
ausdrücklich auf Yoast SEO als fachliches Vorbild.

**Entscheidung**

Textfeld mit den Platzhaltern `%%title%%`, `%%sitename%%`, `%%sitename_alt%%`
und `%%sep%%`; Standardwert `%%title%% %%sep%% %%sitename%%`. Ersetzt wird per
`strtr()`, anschließend werden Mehrfach-Leerzeichen normalisiert und
führende/abschließende Trennzeichen entfernt.

**Begründung**

- Entspricht dem im Ticket genannten Vorbild und ist für Redakteure lesbar.
- Kirbys Query-Sprache (`{{ page.title }}`) wäre mächtiger, würde aber
  beliebige Modell-Queries aus einem Textfeld ausführbar machen und ist für
  Kunden ungeeignet.
- Das Aufräumen verhindert Ergebnisse wie „– Musterfirma", wenn eine Variable
  leer ist.

**Alternativen**

- Select mit festen Mustern. Verworfen: weniger flexibel als vom Ticket
  gefordert („Variablen sollen verwendet werden können").
- Kirby-Query-Sprache. Verworfen, siehe oben.

**Auswirkungen**

Weitere Platzhalter lassen sich im Resolver ergänzen; die Liste im Hilfetext
des Feldes muss dann mitgepflegt werden.

---

## Entscheidung: Einordnung der globalen Social-Standardwerte in die Fallback-Kette

**Kontext**

Das Ticket beschreibt einerseits „Standard Social Title/Description" als globale
Vorgabewerte, andererseits eine Fallback-Kette, in der diese globalen Werte
nicht auftauchen.

**Entscheidung**

- Social Title: Seiten-Social-Title → Seiten-SEO-Titel → **globaler Social
  Title** → generierter SEO-Titel
- Social Description: Seiten-Social-Description → Seiten-Meta-Description →
  **globale Social Description** → globale Meta Description

**Begründung**

Der generierte SEO-Titel bzw. die globale Meta Description sind praktisch immer
gefüllt. Stünden die globalen Social-Werte dahinter, wären sie wirkungslos. In
der gewählten Reihenfolge greifen sie genau dann, wenn eine Seite nichts
Eigenes hinterlegt hat – das entspricht der Bedeutung von „Standardwert" – und
individuelle Seitenwerte behalten trotzdem Vorrang.

**Alternativen**

Globale Social-Werte ganz ans Ende der Kette. Verworfen: sie wären nie
wirksam.

**Auswirkungen**

Wird ein globaler Social Title gepflegt, erscheint er auf allen Seiten ohne
eigenen SEO-Titel. Das ist gewollt und im Hilfetext des Feldes beschrieben.

---

## Entscheidung: `og:locale` und `<html lang>` als Entwickler-Option, nicht als Redaktionsfeld

**Kontext**

`og:locale` muss ausgegeben werden, das Ticket führt die Sprache aber nicht als
pflegbare Einstellung. Gleichzeitig stand im Layout hart `<html lang="en">`,
obwohl die Seite deutschsprachig ist.

**Entscheidung**

Plugin-Option `blackforestweb.seo.locale` mit Standardwert `de_DE`. Bei einer
mehrsprachigen Installation wird stattdessen die Kirby-Sprache verwendet.
`<html lang>` nutzt die daraus abgeleiteten zwei Buchstaben.

**Begründung**

Die Sprache einer Website ist eine technische Grundeinstellung, keine
redaktionelle. Ein weiteres Feld im Dashboard wäre über den Ticket-Umfang
hinausgegangen; ein hart kodierter Wert wäre nicht nachvollziehbar gewesen.
`og:locale` und `<html lang>` stammen so garantiert aus derselben Quelle.

**Alternativen**

- Feld im SEO-Tab. Verworfen: nicht vom Ticket gefordert.
- Weiterhin `lang="en"`. Verworfen: widerspricht dem ausgegebenen `og:locale`.

**Auswirkungen**

Die in den Tickets 002 und 003 als „später" vermerkte Sprachkorrektur ist damit
erledigt.

---

## Entscheidung: Social Image als eigener Datei-Typ, Ausgabe als 1200 × 630-Crop

**Kontext**

Das globale Open-Graph-Bild soll hochgeladen, ausgetauscht, entfernt und mit
Vorschau angezeigt werden. Social-Netzwerke erwarten ein festes Seitenverhältnis.

**Entscheidung**

Analog zu Logo und Favicon aus Ticket 002 ein eigener Datei-Blueprint
`files/og-image.yml` mit `uploads: og-image` und
`query: site.files.template("og-image")`. Rasterbilder werden für die Ausgabe
auf 1200 × 630 zugeschnitten und mit `og:image:width`/`height` ausgegeben,
SVG-Dateien werden unverändert verlinkt.

**Begründung**

- Gleiches Muster wie Logo/Favicon, dadurch getrennte Auswahllisten und
  typgerechte `accept`-Regeln.
- Feste Maße verhindern abgeschnittene oder abgelehnte Vorschaubilder.
- `crop()` funktioniert bei SVG nicht (GD); der Sonderfall wird abgefangen.

**Alternativen**

Originalbild unverändert ausgeben. Verworfen: unvorhersehbare Darstellung in
den Netzwerken.

**Auswirkungen**

Bild-Fallback-Kette: individuelles Social Image der Seite → globales
Open-Graph-Bild → Cover-Bild der Seite. Ohne Bild wird
`twitter:card` automatisch von `summary_large_image` auf `summary` gesetzt.

---

## Entscheidung: Strukturierte Daten aus den allgemeinen Einstellungen

**Kontext**

Das Ticket verlangt, das Unternehmen für Suchmaschinen zu beschreiben und dabei
vorhandene Daten wiederzuverwenden statt doppelt zu pflegen.

**Entscheidung**

`schema.org/Organization` als JSON-LD im `<head>` jeder Seite, gespeist aus
Firmenname, Logo, Adresse, Telefon und E-Mail aus dem Reiter „Einstellungen"
(Ticket 002) sowie den im SEO-Tab gepflegten Social-Profilen (`sameAs`).
Ausgegeben wird nur, wenn mindestens eine echte Unternehmensinformation
vorliegt – Name und URL allein beschreiben nichts.

**Begründung**

- Die in Ticket 002 getroffene Entscheidung, die Adresse in Einzelfelder zu
  zerlegen, zahlt sich hier aus: `PostalAddress` lässt sich ohne Parsing
  befüllen.
- Kein einziges Feld wird doppelt gepflegt, wie vom Ticket gefordert.
- Leere Schlüssel werden herausgefiltert, damit keine unvollständigen
  strukturierten Daten entstehen.

**Alternativen**

- Microdata im Markup. Verworfen: verteilt die Daten über das ganze Template.
- Ausgabe nur auf der Startseite. Verworfen: der Aufwand einer Sonderregel
  steht dem Nutzen nicht gegenüber, und pro Seite entsteht kein Duplikat.

**Auswirkungen**

Kommt später ein Typ wie `LocalBusiness` dazu, ist nur `seoOrganization()`
anzupassen.

---

## Entscheidung: `<title>` wandert aus dem Layout in den SEO-Snippet

**Kontext**

`layout/header.php` erzeugte den Titel bisher selbst
(`$page->title() | $site->title()`). Das Ticket verlangt, dass keine doppelten
SEO-Tags entstehen.

**Entscheidung**

`snippets/seo/head.php` ist die einzige Stelle, die `<title>`,
`meta[name=description]` und `link[rel=canonical]` ausgibt; das Layout bindet
nur noch diesen Snippet ein.

**Begründung**

Ein einziger Ausgabeort macht Doppelungen strukturell unmöglich und stellt
sicher, dass der Titel derselben Fallback-Kette folgt wie `og:title`.

**Alternativen**

Titel im Layout lassen und nur die Meta-Tags im Snippet erzeugen. Verworfen:
zwei Quellen für denselben Wert.

**Auswirkungen**

Open Graph und X/Twitter liegen in `seo/open-graph.php`, die strukturierten
Daten in `seo/schema-organization.php`; beide werden aus `seo/head.php`
eingebunden. Die Schalter für Open Graph und X/Twitter wirken unabhängig
voneinander, Titel/Description/Canonical bleiben immer bestehen.

---

## Nachtrag: Social-Media-Profile in den Reiter „Einstellungen" verschoben

**Kontext**

Der SEO-Reiter enthielt einen Abschnitt „Unternehmen" mit einem Hinweistext und
den Social-Media-Profilen. Die Überschrift hieß `companyHeadline` – genauso wie
die Überschrift der Firmendaten im Reiter „Einstellungen". Feldnamen müssen
innerhalb eines Modell-Blueprints jedoch eindeutig sein, Kirby ersetzte das Feld
deshalb durch den Fehlerhinweis „The field name "companyHeadline" already exists
in your blueprint."

**Entscheidung**

Der komplette Abschnitt ist in den Reiter „Einstellungen" gewandert und liegt
dort als eigener Abschnitt „Social-Media-Profile" direkt unter den Firmendaten.
Im SEO-Reiter entfällt er ersatzlos.

**Begründung**

- Social-Media-Profile sind Unternehmensdaten wie Telefonnummer und Adresse.
  Sie stehen jetzt bei den übrigen Angaben, aus denen die strukturierten Daten
  entstehen – der SEO-Reiter braucht keinen Hinweiskasten mehr, der erklärt,
  dass die Werte anderswo gepflegt werden.
- Ein bloßes Umbenennen der Überschrift hätte den Fehler ebenfalls behoben, aber
  die Aufteilung „Unternehmensdaten an zwei Orten" beibehalten.

**Alternativen**

`companyHeadline` im SEO-Reiter in `seoCompanyHeadline` umbenennen. Verworfen,
siehe oben.

**Auswirkungen**

Das Feld heißt weiterhin `seoSocialProfiles`. Der Name beschreibt die Verwendung
der Daten, und ein Umbenennen würde bereits gepflegte Inhalte verwaisen lassen.
`seoOrganization()` liest das Feld unverändert über den Site-Content und ist von
der Verschiebung nicht betroffen – es war keine Änderung am PHP nötig.

Geprüft wurde außerdem der gesamte Blueprint-Bestand auf weitere doppelte
Feldnamen: `companyHeadline` war die einzige Dublette.
