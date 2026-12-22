# Handbuch Mitgliedsbeitrag für Admidio

🇩🇪 **Deutsch** · 🇬🇧 [English](../en/README.md)

Dieses Handbuch beschreibt **Version 7.0.0-beta.5** des Plugins **Mitgliedsbeitrag** (Plugin-ID `membershipfee`)
für Admidio 6. Es richtet sich an Kassierer/innen, Vorstände und Administrator/innen von Admidio.

**Mitgliedsbeitrag** berechnet Mitgliedsbeiträge anhand der Rollenmitgliedschaften und exportiert sie als
SEPA-XML-Datei oder als Liste (XLSX, CSV). Eine SEPA-XML-Datei schickt das Plugin nicht selbst an die Bank. Dafür wird
ein Homebanking-Programm verwendet, z. B. Jameica/Hibiscus. Manche Banken nehmen die Datei auch per USB-Stick an.

Die Bilder stammen aus einer Testinstallation mit dem erfundenen **Turnverein Beispielhausen e. V.**. Namen, Adressen,
IBANs und Beträge sind erfunden. Farben und Schriften sehen in Ihrem Admidio je nach gewähltem Design etwas anders aus.

## Inhalt

1. [Installation, Zugriff, Update und Entfernen](01-installation.md)
2. [Beitragsrollen](02-beitragsrollen.md)
3. [Beitragsberechnung](03-beitragsberechnung.md)
4. [Menü Beiträge](04-menue-beitraege.md)
5. [Menü SEPA](05-menue-sepa.md)
6. [Menü Rechnung](06-menue-rechnung.md)
7. [Menü Extras und Hilfe](07-menue-extras.md)
8. [Einstellungen](08-einstellungen.md)
9. [Ablauf einer Beitragsberechnung und Übersichts-Widget](09-ablauf.md)

## So funktioniert das Plugin

Beitragsberechnung und Export sind zwei voneinander unabhängige Vorgänge.

1. Zuerst werden anhand der Rollenmitgliedschaften die Beiträge berechnet und in den Profildaten der Mitglieder
   gespeichert. Die dafür nötigen Profilfelder legt das Plugin beim Aktivieren an. Nach dem Speichern ist die
   Berechnung abgeschlossen. Beitrag, Beitragszeitraum oder Sequenztyp können im Profil eines Mitglieds jederzeit
   nachträglich geändert werden.
2. Für den Export liest das Plugin die gespeicherten Daten (z. B. Beitrag und Fälligkeitsdatum) aus den Profilfeldern
   aller Mitglieder. Dabei wird nichts neu berechnet. Die Daten können danach als SEPA-XML-Datei oder als Liste (XLSX,
   CSV) exportiert werden.

Da die Beiträge anhand von Rollenmitgliedschaften ermittelt werden, kennt das Plugin verschiedene Rollentypen. Sie
heißen im weiteren Verlauf **Beitragsrollen**:

- **Altersgestaffelte Rollen**: Der Beitrag hängt vom Alter des Mitglieds ab.
- **Familienrollen**: Ein gemeinsamer Beitrag für Familien oder Gruppen; ein Mitglied ist der Beitragszahler. Eine
  Sonderform sind die **Multiplikatorrollen**, bei denen der Beitrag der Rolle nicht addiert wird, sondern als
  Multiplikator dient.
- **Festbeitragsrollen**: Beiträge für Sparten, Ehrenmitglieder, Jugendliche usw.

Zusätzlich gibt es **Individualbeiträge**, mit denen z. B. Strom- oder Wasserverbrauch berechnet werden kann.

## Wer macht was?

| Wer | Typische Person | Darf |
|---|---|---|
| Mitglied der Zugriffsrolle | Kassierer/in, Schatzmeister/in | alle Seiten des Plugins: berechnen, Fälligkeit setzen, exportieren, E-Mails senden |
| zusätzlich für Einstellungen berechtigt | Kassierer/in ohne Administratorrechte | die Einstellungen über *Extras → Einstellungen* |
| Administrator/in | Webmaster | Plugin installieren und aktivieren, Einstellungen unter *Administration → Einstellungen → Erweiterungen*, Einrichtung nachholen |
| jedes angemeldete Mitglied | – | im Übersichts-Widget den eigenen Beitrag und Zahlungsstand sehen |

Wie der Zugriff genau geregelt ist, steht im Kapitel [Installation](01-installation.md#zugriff-und-rollen).

## Begriffe

- **Beitragsrolle** – eine Rolle mit Beitrag und Beitragszeitraum. Nur solche Rollen zählen für die Berechnung.
- **Zahlungspflichtiger** – die Person, der ein berechneter Beitrag zugeordnet wird; bei Familienrollen ein Mitglied
  der Familie.
- **Kontoinhaber** – die Person, der das Konto gehört. Das Feld bleibt leer, wenn das Mitglied selbst Kontoinhaber ist.
- **Bezahlt-Datum** – kennzeichnet einen bezahlten Beitrag. Es löst Folgeaktionen aus (z. B. FRST wird zu RCUR).
- **Fälligkeitsdatum** – der Tag, an dem eine Lastschrift eingezogen werden soll. Ohne Fälligkeitsdatum kein Export.
- **Sequenztyp** – Art der Lastschrift: Erstlastschrift (FRST), Folgelastschrift (RCUR), letzte Lastschrift (FNAL),
  Einmallastschrift (OOFF).
- **Mandatsreferenz und Mandatsdatum** – Kennung und Datum der Einzugsermächtigung (SEPA-Mandat) eines Mitglieds.
- **Gläubiger-Identifikationsnummer** – die Kennung des Vereins als Lastschrift-Einreicher.
- **Zugriffsrolle** – die Rolle *Zugriff auf das Plugin Mitgliedsbeitrag*, die das Plugin in jeder Organisation
  anlegt.

## Schreibweise

Verweise auf Menüpunkte des Plugins sehen so aus: *→ Menü – Menüpunkt*, z. B. *→ Beiträge – Beitragszahlungen*.
Die Einstellungen des Plugins stehen in den Einstellungen von Admidio unter *Administration → Einstellungen →
Erweiterungen*, in den Bereichen *Mitgliedsbeitrag: …*. Verweise darauf sehen so aus:
*→ Einstellungen – Bereich – Karte*, z. B. *→ Einstellungen – Rollen – Familienrollen*.

## Weitere Informationen

- Quellcode und Versionen: [github.com/rmbinder/Mitgliedsbeitrag](https://github.com/rmbinder/Mitgliedsbeitrag)
- Änderungen von Version 7: [CHANGELOG.md](https://github.com/rmbinder/Mitgliedsbeitrag/blob/v7.0/CHANGELOG.md)
- Demoversion: [admidiopluginsdemo.r-m-b.de](http://admidiopluginsdemo.r-m-b.de/)

## Vorwort des Autors

Im Herbst 2010 wurde ich von meinem damaligen 1. Vorsitzenden gefragt, ob ich den Posten des Schriftführers im
örtlichen Sportverein übernehmen möchte. Ich stimmte nach kurzer Bedenkzeit zu. Die Tätigkeit umfasste u. a. die
Mitgliederverwaltung sowie die Berechnung der Mitgliedsbeiträge.

Ein Programm zur Mitgliederverwaltung war zwar vorhanden, aber, obwohl ich seit 30 Jahren im IT-Bereich tätig war,
kam ich mit diesem Programm nicht zurecht. Verschiedene Funktionen waren nur durch spezielle, undokumentierte
Tastenkombinationen erreichbar.

Ich machte mich deshalb auf die Suche nach einem anderen Programm und wurde bei Admidio fündig. 2011 gab es bereits
das Plugin **Mitgliedsbeitrag** in der Version 1.0.1. Mit Zustimmung des Autors Gerald Lutter habe ich es von ihm
übernommen und seitdem kontinuierlich weiterentwickelt.

2012 wurde das Plugin komplett überarbeitet und mit einem Accordion-Menü versehen. 2013 kam der nächste große
Versionssprung und **Mitgliedsbeitrag** wurde um SEPA-Funktionen erweitert. Bis zu diesem Zeitpunkt gab es noch sehr
wenige SEPA-fähige Programme, kostenlose waren so gut wie nicht zu finden. Später wurde das Accordion-Menü durch ein
Menü ersetzt, wie man es von Excel, Word oder LibreOffice kennt: ein Pulldown-Menü, in dem ein einzelner Befehl
gewählt wird, der dann die passende Seite aufruft.

**Mitgliedsbeitrag** ist anders als andere Programme. Das liegt vor allem daran, dass das Plugin zur Berechnung der
Beiträge die Rollenstruktur von Admidio verwendet: Einer Rolle kann in Admidio ein Beitrag und ein Beitragszeitraum
zugewiesen werden, und diese Angaben wertet das Plugin aus. **Mitgliedsbeitrag** wurde von Grund auf neu entwickelt,
kein anderes Programm diente als Vorbild.

Rainer M. Binder

---

Mitgliedsbeitrag für Admidio · © rmb · [GPL-2.0-only](https://github.com/rmbinder/Mitgliedsbeitrag/blob/master/LICENSE)
