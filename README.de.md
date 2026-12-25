<img src="docs/images/banner-de.webp" alt="Mitgliedsbeitrag für Admidio 6: Beiträge aus Rollen berechnen, SEPA-Lastschriften erstellen" width="100%">

# Mitgliedsbeitrag für Admidio (membershipfee)

🇬🇧 [English](README.md) · 🇩🇪 **Deutsch**

[![Admidio 6](https://img.shields.io/badge/Admidio-6.x-0c3550)](https://www.admidio.org)
[![PHP 8.2+](https://img.shields.io/badge/PHP-8.2%2B-777bb4)](https://www.php.net)
[![Lizenz: GPL-2.0-only](https://img.shields.io/badge/Lizenz-GPL--2.0--only-blue)](LICENSE)

Mitgliedsbeitrag berechnet Mitgliedsbeiträge anhand der Rollenzugehörigkeiten eines Mitglieds.

Mitgliedsbeitrag ist ein Plugin für die Online-Mitgliederverwaltung Admidio (https://www.admidio.org) und kann nicht
ohne sie verwendet werden.

Aus den Beiträgen erzeugt es SEPA-Lastschriftdateien, Rechnungsdaten und Vorabinformationen.

**Version 7.0.0-beta.5** · Plugin-ID `membershipfee` · für Admidio 6 · Autor: rmb

Ausführliche Anleitung mit Bildern: [Deutsch](docs/de/README.md) · [English](docs/en/README.md)
(online: [fritze1974.github.io/Mitgliedsbeitrag](https://fritze1974.github.io/Mitgliedsbeitrag/)). Im Plugin führt
*Hilfe → Dokumentation* dorthin.

---

## Inhalt

1. [Funktionen](#funktionen)
2. [Voraussetzungen](#voraussetzungen)
3. [Installation](#installation)
4. [Update von Version 6.x](#update-von-version-6x)
5. [Update innerhalb von Version 7](#update-innerhalb-von-version-7)
6. [Zugriff und Rollen](#zugriff-und-rollen)
7. [Mehrere Organisationen](#mehrere-organisationen)
8. [Einstellungen](#einstellungen)
9. [Übersichts-Widget](#übersichts-widget)
10. [Standardwerte und Sprachen](#standardwerte-und-sprachen)
11. [Entfernen](#entfernen)
12. [Änderungshistorie](#änderungshistorie)
13. [Lizenz](#lizenz)

---

## Funktionen

- **Beitragsberechnung aus Rollen:** Jede Rolle mit Beitrag und Beitragszeitraum ist eine Beitragsrolle. Das Plugin
  kennt altersgestaffelte Rollen, Familienrollen (auch als Multiplikatorrollen) und Festbeitragsrollen.
- **Anteilige Beiträge** bei Eintritt oder Austritt im laufenden Jahr, wahlweise nach Beitrittsdatum oder
  Rollenmitgliedschaft.
- **Individualbeiträge** mit Grund- und Verbrauchsbetrag, z. B. für Strom oder Wasser.
- **Beitragszahlungen** mit Bezahlt-Datum, Zahlungserinnerung per E-Mail und Beitragsanalyse.
- **SEPA-Lastschrift:** Fälligkeitsdatum, Sequenztypen FRST/RCUR/FNAL/OOFF, XML-Datei im Format
  `pain.008.001.08` (Standard) oder `pain.008.001.02`, Kontrolldatei, Vorabinformation per E-Mail oder als Datei,
  Mandatsreferenzen und Mandatsänderungen.
- **Rechnungsdaten** als XLSX oder CSV für Serienbriefe und Zahlungsaufforderung per E-Mail.
- **Extras:** Mitgliedsnummern erzeugen, Familienrollen abgleichen, Profildaten kopieren, Prüfungen und
  Rollenübersicht.
- **Übersichts-Widget:** Jedes Mitglied sieht auf der Startseite von Admidio seinen eigenen Beitrag und Zahlungsstand.
- **Mehrere Organisationen:** Jede Organisation hat ihre eigene Konfiguration, eigene Profilfelder für Beitrag und
  Mandat und eine eigene Zugriffsrolle.

Eine SEPA-XML-Datei schickt das Plugin nicht selbst an die Bank. Dafür wird ein Homebanking-Programm verwendet,
z. B. Jameica/Hibiscus. Manche Banken nehmen die Datei auch per USB-Stick an.

## Voraussetzungen

- **Admidio 6.0** oder neuer (für Admidio 5 bleibt Version 6.x des Plugins zuständig)
- **PHP 8.2** oder neuer
- MySQL/MariaDB oder PostgreSQL (wie Admidio)

## Installation

1. Die ZIP-Datei des Plugins unter *Administration → Erweiterungen* hochladen. Alternativ den Ordner `membershipfee`
   nach `plugins/` kopieren. Danach liegt dort `plugins/membershipfee/plugin.json`.
2. Admidio installiert das Plugin, legt die Tabelle `adm_plugin_preferences` an (`db_scripts/install.sql`) und den
   Menüpunkt **„Mitgliedsbeitrag“ unter „Erweiterungen“** (Symbol `bi-currency-euro`). Bei einer Vorabversion wie
   `7.0.0-beta.5` warnt Admidio vorher; die Warnung mit *Installieren* bestätigen.
3. Beim **Aktivieren** richtet das Plugin die aktuelle Organisation selbst ein:
   - die Konfiguration mit Standardwerten,
   - die Kategorien *Kontodaten*, *Mitgliedsbeitrag*, *Mitgliedschaft* und *Mandat* mit ihren Profilfeldern
     (IBAN, BIC, Bank, Kontoinhaber, Beitrag, Beitragstext, Bezahlt, Fälligkeitsdatum, Mandatsreferenz,
     Mandatsdatum, Sequenztyp, Mitgliedsnummer, Beitritt usw.),
   - die Rolle **„Zugriff auf das Plugin Mitgliedsbeitrag“** mit der aktivierenden Person als Mitglied. Diese Rolle
     wird beim Menüpunkt unter *Sichtbar für* eingetragen.
4. Unter *Administration → Einstellungen → Erweiterungen* in den Bereichen *Mitgliedsbeitrag: …* die
   Grundeinstellungen eintragen, vor allem die **Kontodaten** des Vereins (die vorbelegten Werte sind Platzhalter)
   und die **Mandatsverwaltung**.
5. Beitragsrollen anlegen und die Grundfunktionen einmal testen, siehe
   [Einrichtung und erster Test](docs/de/01-installation.md#die-ersten-grundeinstellungen).

Fehlen später Profilfelder, Zugriffsrolle oder Menüpunkt, holt das Plugin die Einrichtung nach, sobald ein
Administrator den Menüpunkt aufruft. Die Seite `modules/install_db.php` vergleicht außerdem die erwarteten mit den
vorhandenen Profilfeldern und legt fehlende an.

## Update von Version 6.x

Version 6.x lag im Ordner `MembershipFee` oder `mitgliedsbeitrag`. Ab Version 7 heißen Ordner und Plugin-ID klein
geschrieben `membershipfee`. Admidio benennt den alten Ordner nicht um.

1. Datenbank und den Ordner `adm_my_files` sichern.
2. Admidio auf Version 6 aktualisieren. Das Update verschiebt den alten Plugin-Ordner von `adm_plugins/` nach
   `plugins/`.
3. Im Plugin-Manager steht das alte Plugin unter *Inkompatible Plugins*, weil ihm `plugin.json` fehlt. Es mit dem
   Papierkorb entfernen. Die Rückfrage spricht vom Löschen aller Daten, entfernt werden aber nur die alten Dateien.
   Konfiguration, Profilfelder mit allen Mitgliederdaten, Zugriffsrolle, E-Mail-Texte und Menüpunkt bleiben.
4. Diese Version hochladen. Sie erkennt die bestehende Installation (Einträge mit `PMB__` in
   `adm_plugin_preferences`) und übernimmt sie. Der alte Menüpunkt behält *Sichtbar für*; seine Adresse wird auf den
   neuen Ordner korrigiert.
5. In jeder weiteren Organisation, die das Plugin genutzt hat, das Plugin einmal aktivieren.

Wird das alte Plugin erst nach dem Hochladen der neuen Version entfernt, deaktiviert Admidio dabei auch die neue
Version. Dann das Plugin im Plugin-Manager wieder aktivieren; verloren geht nichts.

## Update innerhalb von Version 7

Die neue ZIP-Datei im Plugin-Manager hochladen und das installierte Plugin ersetzen. Admidio führt nötige
Update-Schritte aus. Einstellungen und Mitgliederdaten bleiben erhalten.

## Zugriff und Rollen

Wer das Plugin benutzen darf, steht beim Menüpunkt *Mitgliedsbeitrag* unter **„Sichtbar für“**
(*Administration → Menü*). Das Plugin prüft das bei jedem Aufruf, auch wenn eine Seite direkt über die Adresszeile
geöffnet wird.

| Wer | Darf |
|---|---|
| Mitglieder einer Rolle unter *Sichtbar für* (normalerweise die Zugriffsrolle) | alle Seiten des Plugins aufrufen: berechnen, exportieren, E-Mails senden, Profildaten ändern |
| alle, wenn unter *Sichtbar für* **keine** Rolle steht | niemand außer Administratoren |
| Administratoren | die Einstellungen unter *Administration → Einstellungen → Erweiterungen*; die Einrichtung einer Organisation über den Menüpunkt nachholen |
| Rollen unter *Mitgliedsbeitrag: Sicherheit → Zugriffsberechtigung für Einstellungen* | zusätzlich die Einstellungen, im Plugin über *Extras → Einstellungen* |

Weitere Personen bekommen Zugriff, indem sie in die Zugriffsrolle aufgenommen werden. Die Rolle darf umbenannt
werden; das Plugin merkt sich ihre ID.

## Mehrere Organisationen

- Jede Organisation aktiviert das Plugin selbst und bekommt dabei eigene Konfiguration, eigene Profilfelder für
  Beitrag, Mitgliedschaft und Mandat und eine eigene Zugriffsrolle. Die Kontodaten (IBAN, BIC, Kontoinhaber …) gelten
  für alle Organisationen.
- In einer **untergeordneten Organisation** lässt sich das Plugin nur aktivieren, wenn die übergeordnete
  Organisation es erlaubt: dort unter *Mitgliedsbeitrag: Sicherheit → Zugriffsberechtigung für Einstellungen* die
  Einstellung **„In untergeordneten Organisationen erlauben“** einschalten (Standard: aus). Sonst lehnt das Plugin das
  Aktivieren mit einer Meldung ab.

## Einstellungen

### Plugin-Einstellungen in Admidio

Im Plugin-Manager bzw. unter *Administration → Einstellungen → Übersicht Erweiterungen*:

| Einstellung | Standard |
|---|---|
| Für wen das Widget freigegeben ist (`membershipfee_plugin_enabled`: Deaktiviert, Aktiviert, Nur für angemeldete Personen) | Nur für angemeldete Personen |
| Widget anzeigen | Immer (weitere Werte: Nur solange der Beitrag offen ist, Niemals) |

### Einstellungen des Plugins

Unter *Administration → Einstellungen → Erweiterungen* in fünf Bereichen; jede Karte hat ihr eigenes *Speichern*:

| Bereich | Karten |
|---|---|
| Mitgliedsbeitrag: Beiträge | Beitragseinstellungen, Prüfungen, Löschen |
| Mitgliedsbeitrag: Rollen | Altersgestaffelte Rollen, Familienrollen, Multiplikatorrollen, Erweiterte Rollenbearbeitung, Terminauswahl, Individualbeiträge |
| Mitgliedsbeitrag: Export & Kommunikation | SEPA, Rechnung, E-Mail-Benachrichtigungen, Systembenachrichtigung |
| Mitgliedsbeitrag: System | Kontodaten, Mandatsverwaltung, Ansichtsdefinitionen, Übersichts-Widget, Änderungshistorie, Voreinstellung Rollenauswahl, Deinstallation |
| Mitgliedsbeitrag: Sicherheit | Zugriffsberechtigung für Einstellungen (in der übergeordneten Organisation zusätzlich „In untergeordneten Organisationen erlauben“) |

Einzelheiten im Kapitel [Einstellungen](docs/de/08-einstellungen.md).

## Übersichts-Widget

Auf der Übersichtsseite von Admidio sieht ein angemeldetes Mitglied seinen Beitrag, den Beitragstext, die
Zahlungsart (Lastschrift mit teilweise verdeckter IBAN oder Rechnung/Überweisung), das Bezahlt-Datum und die
Fälligkeit. Mitglieder ohne eigenen Beitrag, z. B. Ehrenmitglieder oder Familienmitglieder, deren Beitrag eine andere
Person zahlt, sehen das Widget nie.

## Standardwerte und Sprachen

Sprachdateien gibt es für Deutsch (`de.xml` du, `de-DE.xml` Sie), Englisch, Französisch, Niederländisch, Norwegisch,
Rumänisch und Spanisch.

Standardwerte, die das Plugin in die Datenbank schreibt, kommen aus den Sprachdateien, in der Sprache, die in diesem
Moment aktiv ist:

- die Standardeinstellungen in `src/configdata.php` (Präfix und Suffix des Beitragstexts, Präfix und Beschreibung der
  Familienrolle, Beispielbank und Kontoinhaber, Dateiname der Rechnung, Präfixe der Mandatsreferenz), geschrieben beim
  ersten Start des Plugins oder wenn eine Einstellung hinzukommt;
- die Beschreibungen der Profilfelder, die das Plugin anlegt (`src/Service/Installation.php`);
- die E-Mail-Texte, geschrieben beim ersten Anzeigen.

Diese Sprachschlüssel beginnen mit `PLG_MEMBERSHIPFEE_DEFAULT_`. Einmal geschrieben, gehört ein Wert der Organisation:
Ein späterer Sprachwechsel ändert ihn nicht. Das voreingestellte Präfix des Beitragstexts enthält das aktuelle Jahr.
Werte, die in SEPA-Dateien landen, verwenden nur dort erlaubte Zeichen.

Auch die Kennung der Zahlungsinformation in der SEPA-XML-Datei (`PLG_MEMBERSHIPFEE_SEPA_PAYMENT_ID`) kommt aus den
Sprachdateien.

## Entfernen

- *Mitgliedsbeitrag: System → Deinstallation* löscht in der **aktuellen Organisation** Zugriffsrolle, Konfiguration,
  E-Mail-Texte sowie Profilfelder und Kategorien und deaktiviert das Plugin dort. Der Menüpunkt bleibt.
- *Administration → Erweiterungen → Entfernen* löscht in **allen** Organisationen Zugriffsrollen, Konfiguration und
  E-Mail-Texte. Die Profilfelder mit den Mitgliederdaten werden ebenfalls gelöscht, außer ein anderes installiertes
  Plugin benutzt sie mit (derzeit `cashbook`). Admidio zeigt vor dem Entfernen an, welcher Fall gilt. Eine Rolle, die
  sich nicht löschen lässt, wird ins Protokoll geschrieben.

Gelöschte Mitgliederdaten wie IBAN oder Mitgliedsnummer lassen sich nicht wiederherstellen. Vorher die Datenbank
sichern. Wer die Daten behalten will, **deaktiviert** das Plugin nur.

## Änderungshistorie

Die Änderungen von Version 7.0.0 (Admidio 6) stehen in [CHANGELOG.md](CHANGELOG.md).
Die [Änderungshistorie](https://www.admidio.org/dokuwiki/doku.php?id=de:plugins:mitgliedsbeitrag#aenderungshistorie)
informiert ausführlich über die Fehlerbehebungen und Verbesserungen in jeder Version.

## Lizenz

Mitgliedsbeitrag für Admidio · © rmb

Freie Software unter der **GNU General Public License, Version 2** (`GPL-2.0-only`), siehe [LICENSE](LICENSE).
