# 1. Installation, Zugriff, Update und Entfernen

[← Inhalt](README.md) · [Weiter: Beitragsrollen →](02-beitragsrollen.md) · 🇬🇧 [English](../en/01-installation.md)

Version 7 des Plugins läuft ab Admidio 6.0 mit PHP 8.2 oder neuer, auf MySQL/MariaDB oder PostgreSQL. Für Admidio 5
ist weiterhin Version 6.x zuständig. Ordner und Plugin-ID heißen ab Version 7 durchgehend klein geschrieben
`membershipfee`.

## Neu installieren

1. In Admidio unter *Administration → Erweiterungen* die ZIP-Datei des Plugins hochladen. Alternativ den Ordner
   `membershipfee` nach `plugins/` kopieren und das Plugin dort installieren.
2. Admidio installiert das Plugin und legt dabei die Tabelle `adm_plugin_preferences` und den Menüpunkt
   **Mitgliedsbeitrag** unter *Erweiterungen* an. Bei einer Vorabversion (z. B. `7.0.0-beta.5`) zeigt Admidio vorher
   eine Warnung, die mit *Installieren* bestätigt wird.
3. Das Plugin für die Organisation **aktivieren**. Dabei richtet es die Organisation selbst ein:
   - die Konfiguration mit Standardwerten in der Tabelle `adm_plugin_preferences`,
   - die Kategorien und Profilfelder (siehe unten),
   - die Rolle *Zugriff auf das Plugin Mitgliedsbeitrag* (im Folgenden **Zugriffsrolle**) mit der aktivierenden Person
     als Mitglied. Diese Rolle wird beim Menüpunkt unter *Sichtbar für* eingetragen.
4. Jede weitere Organisation aktiviert das Plugin selbst und bekommt dabei ihre eigene Einrichtung (siehe
   [Mehrere Organisationen](#mehrere-organisationen)).

![Plugin-Manager mit installiertem Mitgliedsbeitrag](../images/de/01-plugin-manager.png)

Fehlen später Profilfelder, die Zugriffsrolle oder der Menüpunkt, holt das Plugin die Einrichtung nach, sobald eine
Administratorin oder ein Administrator den Menüpunkt *Mitgliedsbeitrag* aufruft. Das gilt auch, wenn unter
*Sichtbar für* gerade nur die Zugriffsrolle einer anderen Organisation steht.

### Angelegte Profilfelder

| Kategorie | Profilfelder | gilt für |
|---|---|---|
| Kontodaten | IBAN, BIC, Bank, Kontoinhaber, KtoInh-Straße, KtoInh-PLZ, KtoInh-Ort, KtoInh-E-Mail, Ursprüngliche IBAN, Ursprüngliche Bank | alle Organisationen |
| Mitgliedschaft | Mitgliedsnummer, Beitritt | je Organisation |
| Mitgliedsbeitrag | Bezahlt, Beitrag, Beitragstext, Sequenztyp, Fälligkeitsdatum | je Organisation |
| Mandat | Mandatsreferenz, Mandatsdatum, Ursprüngliche Mandatsreferenz | je Organisation |

> **Hinweis**
> Die Seite *Installation* (`modules/install_db.php`) vergleicht die erwarteten mit den vorhandenen Profilfeldern
> (SOLL-IST-Vergleich) und legt fehlende Felder und Kategorien nach Rückfrage an.

## Zugriff und Rollen

Wer das Plugin benutzen darf, legt der Menüpunkt *Mitgliedsbeitrag* fest (*Administration → Menü*, Feld
**Sichtbar für**). Das Plugin prüft das auf jeder Seite, auch wenn eine Seite direkt über die Adresszeile des Browsers
aufgerufen wird, z. B. `…/plugins/membershipfee/modules/payments.php`.

![Menüpunkt Mitgliedsbeitrag mit der Zugriffsrolle unter „Sichtbar für“](../images/de/02-menue-sichtbar-fuer.png)

- Wer Mitglied einer Rolle unter *Sichtbar für* ist, darf alle Seiten des Plugins aufrufen. Normalerweise steht dort
  die Zugriffsrolle. Weitere Berechtigte werden einfach in die Zugriffsrolle aufgenommen.
- Steht unter *Sichtbar für* **keine** Rolle, dürfen nur Administrator/innen das Plugin benutzen.
- Administrator/innen sind nicht automatisch berechtigt. Sie brauchen ebenfalls eine Rolle unter *Sichtbar für*;
  die aktivierende Person ist deshalb von Anfang an Mitglied der Zugriffsrolle.
- Die Zugriffsrolle darf umbenannt werden. Das Plugin merkt sich ihre ID. Bei einer Übernahme aus Version 6 erkennt es
  die alte Rolle an ihrem Namen in jeder Sprache des Plugins.

Die **Einstellungen** des Plugins stehen unter *Administration → Einstellungen → Erweiterungen* und sind dort nur
Administrator/innen zugänglich. Weitere Rollen werden unter
*→ Einstellungen – Sicherheit – Zugriffsberechtigung für Einstellungen* berechtigt; sie erreichen die Einstellungen im
Plugin über *→ Extras – Einstellungen*.

## Mehrere Organisationen

Nutzt Admidio mehrere Organisationen, gilt:

- Jede Organisation aktiviert das Plugin selbst. Konfiguration, Zugriffsrolle, E-Mail-Texte und die Profilfelder der
  Kategorien *Mitgliedschaft*, *Mitgliedsbeitrag* und *Mandat* gibt es je Organisation. Die *Kontodaten* gelten für
  alle Organisationen gemeinsam.
- Den Menüpunkt gibt es nur einmal. Unter *Sichtbar für* stehen deshalb die Zugriffsrollen aller Organisationen, die
  das Plugin aktiviert haben.
- In einer **untergeordneten Organisation** lässt sich das Plugin nur aktivieren, wenn die übergeordnete Organisation
  es freigibt. Dazu in der übergeordneten Organisation unter
  *→ Einstellungen – Sicherheit – Zugriffsberechtigung für Einstellungen* die Einstellung
  **In untergeordneten Organisationen erlauben** einschalten und speichern. Standard ist *aus*. Ohne Freigabe lehnt das
  Plugin das Aktivieren mit der Meldung ab, dass die übergeordnete Organisation es nicht freigegeben hat.

![Zugriffsberechtigung für Einstellungen mit „In untergeordneten Organisationen erlauben“](../images/de/03-einst-sicherheit.png)

## Update von Admidio 5 (Plugin-Version 6.x)

Version 6.x lag im Ordner `MembershipFee` (bzw. `mitgliedsbeitrag`). Admidio benennt den alten Ordner beim Update
nicht um.

1. Datenbank und den Ordner `adm_my_files` sichern.
2. Admidio auf Version 6 aktualisieren. Das Update verschiebt den alten Plugin-Ordner von `adm_plugins/` nach
   `plugins/`.
3. Im Plugin-Manager (*Administration → Erweiterungen*) steht das alte Plugin `MembershipFee` unter
   *Inkompatible Plugins*, weil ihm die Datei `plugin.json` fehlt. Es über den Papierkorb entfernen.
   Die Rückfrage meldet, dass alle Daten des Plugins gelöscht werden. Gelöscht werden aber nur die alten Dateien.
   Konfiguration, Profilfelder mit allen Mitgliederdaten, Zugriffsrolle, E-Mail-Texte und Menüpunkt bleiben erhalten.
4. Die neue Version als ZIP-Datei hochladen. Sie wird im Ordner `membershipfee` installiert und aktiviert. Die
   bestehende Installation wird erkannt (Einträge mit `PMB__` in `adm_plugin_preferences`) und übernommen:
   Konfiguration, Profilfelder mit allen Mitgliederdaten, Zugriffsrolle und E-Mail-Texte bleiben unverändert, und der
   alte Menüpunkt behält seine Einstellung *Sichtbar für*. Seine Adresse wird dabei auf den neuen Ordner korrigiert.
5. In jeder weiteren Organisation, die das Plugin genutzt hat, das Plugin ebenfalls einmal aktivieren.

> **Hinweis**
> Wird das alte Plugin erst nach dem Hochladen der neuen Version entfernt, deaktiviert Admidio dabei auch die neue
> Version. Sie dann im Plugin-Manager wieder aktivieren. Sonst geht nichts verloren.

## Update innerhalb von Version 7

Im Plugin-Manager die neue ZIP-Datei hochladen und das installierte Plugin ersetzen. Admidio ersetzt die Dateien und
führt nötige Update-Schritte aus. Einstellungen und Daten bleiben erhalten.

## Entfernen

- *→ Einstellungen – System – Deinstallation* löscht in der **aktuellen Organisation** Zugriffsrolle, Konfiguration,
  E-Mail-Texte sowie Profilfelder und Kategorien und deaktiviert das Plugin dort. Der Menüpunkt bleibt. Details im
  Kapitel [Einstellungen](08-einstellungen.md#deinstallation).
- *Administration → Erweiterungen → Entfernen* löscht in **allen** Organisationen Zugriffsrollen, Konfiguration und
  E-Mail-Texte. Die Profilfelder mit den Mitgliederdaten werden ebenfalls gelöscht, außer ein anderes installiertes
  Plugin benutzt sie mit (derzeit *cashbook*). Admidio zeigt vor dem Entfernen an, welcher Fall gilt. Lässt sich eine
  Zugriffsrolle nicht löschen, schreibt das Plugin das ins Protokoll von Admidio.

<!-- Bild folgt später: ![Rückfrage beim Entfernen im Plugin-Manager](../images/de/04-entfernen-hinweis.png) -->

> **Achtung**
> Gelöschte Mitgliederdaten (z. B. IBAN oder Mitgliedsnummer) können nicht wiederhergestellt werden. Vorher die
> Datenbank sichern. Wer die Daten behalten will, deaktiviert das Plugin nur.

## Die ersten Grundeinstellungen

Nach der Installation sind einige Grundeinstellungen nötig, unter *Administration → Einstellungen → Erweiterungen*:

- **Beiträge – Beitragseinstellungen**: allgemeine Einstellungen wie die anteilige Beitragsberechnung. Jeder Punkt hat
  einen kurzen Hilfetext.
- **System – Kontodaten**: die Kontoverbindung und Gläubiger-Identifikationsnummer des Vereins. Die vorbelegten Werte
  (*Musterverein e.V.*, *Sparkasse Musterstadt*, IBAN `DE123456789` usw.) sind Platzhalter und müssen ersetzt werden.
- **System – Mandatsverwaltung**: Unter *Datenfeld für die laufende Nummer* die richtige Auswahl treffen (Standard:
  Benutzer-ID). Das Datenfeld bestimmt einen wichtigen Teil der Mandatsreferenz. Eine einmal getroffene Entscheidung
  sollte nicht mehr geändert werden.
- **System – Ansichtsdefinitionen**: Zu jeder Spalte muss ein Inhaltsfeld angegeben sein, kein Feld darf leer sein.

> **Hintergrund**
> Gelegentlich werden bei der Installation die IDs von Profilfeldern nicht richtig erkannt. Das ist daran zu sehen,
> dass bei einigen Spalten der Ansichtsdefinitionen das Inhaltsfeld leer ist. Dann in den Ansichtsdefinitionen einmal
> *Speichern* anklicken.

## Grundfunktionen testen

Nach der Installation sollten die Grundfunktionen einmal mit einem Testmitglied geprüft werden.

### Die Ansichten

Mehrere Seiten des Plugins zeigen nur Mitglieder an, die bestimmte Voraussetzungen erfüllen:

| Seite | zeigt Mitglieder, bei denen … |
|---|---|
| Beitragszahlungen | das Profilfeld *Beitrag* nicht leer ist |
| Rechnungsdaten | *Beitrag* nicht leer und keine IBAN eingetragen ist |
| Fälligkeitsdatum | *Beitrag*, *Mandatsreferenz*, *Mandatsdatum* und *IBAN* eingetragen sind und *Bezahlt* leer ist |
| Vorabinformation | Mandatsreferenz, Mandatsdatum, IBAN und ein Fälligkeitsdatum eingetragen sind |

1. Im Profil eines Testmitglieds unter **Beitrag** die Zahl 99 eintragen. Auf der Startseite des Plugins steht jetzt
   bei *Gesamtsumme* der Betrag 99, und unter *→ Beiträge – Beitragszahlungen* erscheint genau dieses Mitglied.
2. Im selben Profil Mandatsreferenz, Mandatsdatum und eine Test-IBAN eintragen. Unter *→ SEPA – Fälligkeitsdatum*
   wird das Mitglied jetzt angezeigt. Die Checkbox in der ersten Spalte anklicken; in der Spalte *Fälligkeitsdatum*
   wird das gewählte Datum eingetragen.
3. Unter *→ SEPA – Export* steht jetzt eine Zeile. *FRST* anklicken, *XML-Datei* wählen und *Exportdatei erstellen*
   anklicken. Danach *Kontrolldatei* wählen und wieder *Exportdatei erstellen* anklicken. Die Kontrolldatei enthält
   dieselben Daten wie die XML-Datei, nur besser lesbar.

### Beitragsberechnung

1. Die Werte des vorigen Abschnitts beim Testmitglied wieder löschen (Beitrag, Mandatsreferenz, Mandatsdatum,
   Fälligkeitsdatum usw.).
2. Eine Rolle anlegen und dort als Beitrag **99** und als Beitragszeitraum **jährlich** eintragen.
3. Das Testmitglied in diese Rolle aufnehmen und unter *→ Beiträge – Neuberechnung* eine Beitragsberechnung
   durchführen und speichern.
4. Zeigt *→ Beiträge – Beitragszahlungen* den errechneten Beitrag richtig an, funktionieren alle Grundfunktionen.

Die Testrolle kann jetzt wieder gelöscht werden. Den berechneten Beitrag entfernt
*→ Einstellungen – Beiträge – Löschen – Alles löschen*.

---

[← Inhalt](README.md) · [Weiter: Beitragsrollen →](02-beitragsrollen.md)
