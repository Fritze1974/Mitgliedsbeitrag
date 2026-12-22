# 8. Einstellungen

[← Menü Extras](07-menue-extras.md) · [Inhalt](README.md) · [Weiter: Ablauf einer Beitragsberechnung →](09-ablauf.md) · 🇬🇧 [English](../en/08-preferences.md)

Alle Einstellungen des Plugins stehen in den Einstellungen von Admidio unter *Administration → Einstellungen →
Erweiterungen*. Dort gibt es fünf Bereiche: *Mitgliedsbeitrag: Beiträge*, *Mitgliedsbeitrag: Rollen*,
*Mitgliedsbeitrag: Export & Kommunikation*, *Mitgliedsbeitrag: System* und *Mitgliedsbeitrag: Sicherheit*. Jeder
Bereich zeigt seine Unterbereiche als Karten untereinander; jede Karte wird mit ihrem eigenen *Speichern* gesichert.
Zusätzlich steht unter *Übersicht Erweiterungen* ein Eintrag *Mitgliedsbeitrag* mit der Einstellung **Widget anzeigen**
(siehe [Übersichts-Widget](09-ablauf.md#übersichts-widget)).

Die Einstellungen von Admidio dürfen nur Administratoren aufrufen. Rollen, denen die Einstellungen unter
*Mitgliedsbeitrag: Sicherheit – Zugriffsberechtigung für Einstellungen* freigegeben sind, erreichen sie im Plugin über
*→ Extras – Einstellungen*; Administratoren sehen diesen Menüpunkt nicht.

| Bereich | Karten |
|---|---|
| Mitgliedsbeitrag: Beiträge | Beitragseinstellungen, Prüfungen, Löschen |
| Mitgliedsbeitrag: Rollen | Altersgestaffelte Rollen, Familienrollen, Multiplikatorrollen, Erweiterte Rollenbearbeitung, Terminauswahl, Individualbeiträge |
| Mitgliedsbeitrag: Export & Kommunikation | SEPA, Rechnung, E-Mail-Benachrichtigungen, Systembenachrichtigung |
| Mitgliedsbeitrag: System | Kontodaten, Mandatsverwaltung, Ansichtsdefinitionen, Übersichts-Widget, Änderungshistorie, Voreinstellung Rollenauswahl, Deinstallation |
| Mitgliedsbeitrag: Sicherheit | Zugriffsberechtigung für Einstellungen |

![Bereiche des Plugins unter Einstellungen → Erweiterungen](../images/de/30-einstellungen-bereiche.png)

## Beiträge

### Beitragseinstellungen

Allgemeine Einstellungen zur Beitragsberechnung: Präfix und Suffix des Beitragstexts, anteilige
Beitragsberechnung, Abrunden der Beiträge, Mindestberechnungsbetrag, Namen im Beitragstext und Trennzeichen. Jeder
Punkt hat einen kurzen Hilfetext.

![Beitragseinstellungen](../images/de/31-einst-beitragseinstellungen.png)

### Prüfungen

Einstellungen für die [Prüfungen](07-menue-extras.md#prüfungen). Jede Prüfung kann hier einzeln aktiviert werden.
Manche Prüfungen haben eigene Einstellungen. Sie wirken sich nicht auf die Beitragsberechnung aus.

![Prüfungen](../images/de/32-einst-pruefungen.png)

**Rollenmitgliedschaft (Altersgestaffelte Rollen)**: Hier wird gewählt, welche Staffelungen nicht in die Prüfung
einbezogen werden.

**Rollenmitgliedschaft (Pflicht)**: Hier werden alle Beitragsrollen gewählt, von denen ein Mitglied mindestens einer
angehören muss. Alle möglichen Rollen werden markiert.

Beispiel: Ein Mitglied soll entweder in einer altersgestaffelten Rolle **oder** in einer Familienrolle **oder** in
der Rolle Ehrenmitglieder sein. Dann werden *Altersgestaffelte Rollen*, *Familienrollen* und *Ehrenmitglieder*
markiert.

**Rollenmitgliedschaft (Ausschluss)**: Hier wird gewählt, welche Beitragsrollen sich gegenseitig ausschließen. Darf ein
Mitglied z. B. nicht gleichzeitig in einer altersgestaffelten Rolle und einer Familienrolle sein (doppelte
Beitragsberechnung), wird *Altersgestaffelte Rollen ./. Familienrollen* markiert.

Mit der **Kategorieauswahl** werden die Kategorien gewählt, deren Rollen ein Mitglied grundsätzlich angehören muss, um
bei den Prüfungen der Rollenmitgliedschaften berücksichtigt zu werden. Ohne Auswahl ist diese Option ohne Wirkung.

**Familienrollen**: Hier werden die Prüfbedingungen für Familienrollen festgelegt. Für jedes Präfix einer
Familienrolle kann eine eigene Prüfbedingung im Format `von*bis:Anzahl` angegeben werden. Mehrere Bedingungen werden
durch Semikolon getrennt. Geprüft wird, ob ein Mitglied einer Familienrolle aufgrund seines Alters nicht in einer
Familienrolle mit diesem Präfix sein dürfte. Alle Prüfungen beziehen sich auf den Referenzzeitpunkt der
altersgestaffelten Rollen.

Beispiele für Prüfbedingungen:

| Geprüft wird auf | Prüfbedingung |
|---|---|
| 0 Personen von 0 bis 17, 2 Personen von 18 bis 59, 0 Personen von 60 bis 99 | `0*17:0;18*59:2;60*99:0` |
| 0 Personen von 0 bis 13, 1 Person von 14 bis 17, 2 Personen von 18 bis 59, 0 Personen von 60 bis 99 | `0*13:0;14*17:1;18*59:2;60*99:0` |
| 0 Personen von 0 bis 17, 1 Person von 18 bis 59, 1 Person von 60 bis 99 | `0*17:0;18*59:1;60*99:1` |
| 0 Personen von 0 bis 17, 0 Personen von 18 bis 59, 2 Personen von 60 bis 99 | `0*17:0;18*59:0;60*99:2` |

**Erweiterte Prüfbedingungen**: Die Syntax lautet `von*bis:Anzahl1:Anzahl2:…:AnzahlN`. Beispiel: `0*14:0:2:4` prüft,
ob in der Rolle 0, 2 oder 4 Mitglieder im Alter von 0 bis 14 Jahren sind.

<details markdown="1">
<summary>Beispiel aus der Praxis: Familienrollen-Präfixe des Plugin-Autors</summary>

Altersgrenzen: Kind 0 bis 13 Jahre, Jugendlicher 14 bis 17 Jahre, Erwachsener 18 bis 59 Jahre, Senior 60 bis 99 Jahre.

| Familienrollen-Präfix | Beschreibung | Prüfbedingung |
|---|---|---|
| FamERW1+JUG1+0 | 1 Erwachsener + 1 Jugendlicher | `0*13:0;14*17:1;18*59:1;60*99:0` |
| FamERW1+JUG1+KND1 | 1 Erwachsener + 1 Jugendlicher + 1 Kind | `0*13:1;14*17:1;18*59:1;60*99:0` |
| FamERW1+JUG1+KND2 | 1 Erwachsener + 1 Jugendlicher + 2 Kinder | `0*13:2;14*17:1;18*59:1;60*99:0` |
| FamERW1+JUG1+SEN1 | 1 Erwachsener + 1 Jugendlicher + 1 Senior | `0*13:0;14*17:1;18*59:1;60*99:1` |
| FamERW1+KND1 | 1 Erwachsener + 1 Kind | `0*13:1;14*17:0;18*59:1;60*99:0` |
| FamERW1+KND2 | 1 Erwachsener + 2 Kinder | `0*13:2;14*17:0;18*59:1;60*99:0` |
| FamERW1+KNDx | 1 Erwachsener + viele Kinder | `14*17:0;18*59:1;60*99:0` |
| FamERW1+SEN1 | 1 Erwachsener + 1 Senior | `0*17:0;18*59:1;60*99:1` |
| FamERW1+STD1+SEN1 | 1 Erwachsener + 1 Student + 1 Senior | `0*13:0;14*24:1;25*59:1;60*99:1` |
| FamERW2+0 | 2 Erwachsene | `0*17:0;18*59:2;60*99:0` |
| FamERW2+ERW1+0 | 3 Erwachsene | `0*17:0;18*59:3;60*99:0` |
| FamERW2+ERW1+JUG1+0 | 3 Erwachsene + 1 Jugendlicher | `0*13:0;14*17:1;18*59:3;60*99:0` |
| FamERW2+ERW1+JUG1+KNDx | 3 Erwachsene + 1 Jugendlicher + viele Kinder | `14*17:1;18*59:3;60*99:0` |
| FamERW2+ERW1+JUG2 | 3 Erwachsene + 2 Jugendliche | `0*13:0;14*17:2;18*59:3;60*99:0` |
| FamERW2+ERW1+KNDx | 3 Erwachsene + viele Kinder | `14*17:0;18*59:3;60*99:0` |
| FamERW2+ERW2 | 4 Erwachsene | `0*17:0;18*59:4;60*99:0` |
| FamERW2+JUG1+0 | 2 Erwachsene + 1 Jugendlicher | `0*13:0;14*17:1;18*59:2;60*99:0` |
| FamERW2+JUG1+KNDx | 2 Erwachsene + 1 Jugendlicher + viele Kinder | `14*17:1;18*59:2;60*99:0` |
| FamERW2+JUG2+0 | 2 Erwachsene + 2 Jugendliche | `0*13:0;14*17:2;18*59:2;60*99:0` |
| FamERW2+JUG2+KNDx | 2 Erwachsene + 2 Jugendliche + viele Kinder | `14*17:2;18*59:2;60*99:0` |
| FamERW2+KNDx | 2 Erwachsene + viele Kinder | `14*17:0;18*59:2;60*99:0` |
| FamERW2+SEN1 | 2 Erwachsene + 1 Senior | `0*17:0;18*59:2;60*99:1` |
| FamERW2+STD1 | 2 Erwachsene + 1 Student | `0*13:0;14*24:1;25*59:2;60*99:0` |
| FamSEN2 | 2 Senioren | `0*59:0;60*99:2` |

Die erste Einrichtung kostet Zeit und braucht eine gute Planung. Beispiel: Max Mustermann tritt mit Ehefrau und
vielen Kindern dem Verein bei. Dazu wird die Rolle **FamERW2+KNDx Mustermann Max** angelegt.

- Nach einigen Jahren wird eines der Kinder Jugendlicher: Die Rolle heißt jetzt **FamERW2+JUG1+KNDx Mustermann Max**.
- Später wird ein zweites Kind Jugendlicher: **FamERW2+JUG2+KNDx Mustermann Max**.
- Dann wird einer der Jugendlichen erwachsen: **FamERW2+ERW1+JUG1+KNDx Mustermann Max**.

Fazit: viel Arbeit bei der Einrichtung, danach läuft es fast von selbst.

</details>

**Weitere Prüfungen**: Kontodaten, Mandatsverwaltung, IBAN-Test und BIC-Test werden einfach aktiviert oder
deaktiviert.

### Löschen

Über **Löschen** werden Beitrag, Beitragstext, Bezahlt-Datum oder Fälligkeitsdatum in der Datenbank gelöscht. Hinter
jeder Option steht die Anzahl der betroffenen Mitglieder.

| Option | löscht |
|---|---|
| Alles löschen | alle Beiträge mit Beitragstext und Bezahlt-Datum, z. B. am Ende eines Beitragsjahres |
| Mit Bezahlt-Datum | nur die Beiträge (mit Beitragstext und Bezahlt-Datum), bei denen ein Bezahlt-Datum vorhanden ist |
| Ohne Bezahlt-Datum | nur die Beiträge (mit Beitragstext), bei denen kein Bezahlt-Datum vorhanden ist |
| Nur Bezahlt-Datum | nur das Bezahlt-Datum |
| Nur Fälligkeitsdatum | nur das Fälligkeitsdatum |

![Löschen](../images/de/33-einst-loeschen.png)

## Rollen

### Altersgestaffelte Rollen

Monatsversatz und Trennzeichen der [altersgestaffelten Rollen](02-beitragsrollen.md#altersgestaffelte-rollen).

![Altersgestaffelte Rollen](../images/de/44-einst-altersgestaffelte-rollen.png)

### Familienrollen

Präfix, Beitrag, Beitragszeitraum und Beschreibung der [Familienrollen](02-beitragsrollen.md#familienrollen).

![Familienrollen](../images/de/34-einst-familienrollen.png)

### Multiplikatorrollen

Hier werden eine oder mehrere Familienrollen als
[Multiplikatorrollen](02-beitragsrollen.md#multiplikatorrollen) festgelegt.

![Multiplikatorrollen](../images/de/45-einst-multiplikatorrollen.png)

### Erweiterte Rollenbearbeitung

Hier werden Beitrag, Beitragszeitraum und Beschreibung der Beitragsrollen (außer Familienrollen) bearbeitet. Nur hier
kann ein Beitrag mit Nachkommastellen oder ein negativer Beitrag eingegeben werden. Unter *Gruppen & Rollen* ist das
nicht möglich.

![Erweiterte Rollenbearbeitung](../images/de/46-einst-erweiterte-rollenbearbeitung.png)

### Terminauswahl

Im Admidio-Modul *Veranstaltungen* können Veranstaltungen angelegt werden. Ist bei einer Veranstaltung die Anmeldung
erlaubt, legt Admidio eine Rolle mit dem Namen der Veranstaltung an, und alle Teilnehmenden werden Mitglied dieser
Rolle. Für diese besondere Rolle kann in Admidio kein Beitrag und kein Beitragszeitraum eingetragen werden.

Die **Terminauswahl** gibt den gewählten Veranstaltungen einen Beitrag von 0 und den Beitragszeitraum *einmalig*.
Damit erkennt das Plugin sie als Beitragsrollen, und der Beitrag kann unter *Erweiterte Rollenbearbeitung* eingetragen
werden.

![Terminauswahl](../images/de/47-einst-terminauswahl.png)

### Individualbeiträge

Hier wird das Modul [Individualbeiträge](02-beitragsrollen.md#individualbeiträge) aktiviert und es werden die
Konfigurationen angelegt.

![Individualbeiträge mit Grund- und Verbrauchsbetrag](../images/de/35-einst-individualbeitraege.png)

## Export & Kommunikation

### SEPA

| Einstellung | Standard |
|---|---|
| XML-Dateiname (ohne Endung) | `sepa` |
| XML-Datei Format | `pain.008.001.08` (Alternative: `pain.008.001.02`) |
| Kontrolldateiname und Kontrolldateityp | XLSX oder CSV |
| Vorabinformation Exportdateiname und Exportdateityp | XLSX oder CSV |
| Fälligkeitsdatum für alle | aus; ermöglicht ein Fälligkeitsdatum auch ohne IBAN und Mandatsdaten |

Dateinamen werden ohne Endung angegeben. Das Plugin hängt Fälligkeitsdatum und Sequenztyp an, z. B.
`sepa_2026-03-01-RCUR.xml`.

![SEPA mit Format der XML-Datei](../images/de/36-einst-sepa.png)

### Rechnung

Dateiname und Dateityp für den Export der Rechnungsdaten.

![Rechnung](../images/de/48-einst-rechnung.png)

### E-Mail-Benachrichtigungen

Die Texte für Zahlungserinnerung (*Beitragszahlungen E-Mail-Text*), Vorabinformation und Zahlungsaufforderung
(*Rechnung E-Mail-Text*). Die Standardtexte kommen aus der Sprachdatei, die beim ersten Anzeigen aktiv ist. Jeder Text besteht aus Betreff und
Inhalt, getrennt durch die Platzhalter `#subject#` und `#content#`. Welche weiteren Platzhalter es gibt, steht in der
Beschreibung auf der Seite.

![E-Mail-Benachrichtigungen](../images/de/37-einst-email.png)

### Systembenachrichtigung

Admidio benachrichtigt bei Profiländerungen. Bei Arbeiten mit dem Plugin (z. B. einer Neuberechnung) können dabei
sehr viele Benachrichtigungen entstehen. Hier können sie für das Plugin vorübergehend ausgesetzt werden.

![Systembenachrichtigung](../images/de/49-einst-systembenachrichtigung.png)

## System

### Kontodaten

Die Kontodaten des Vereins: IBAN, BIC, Bank, Zahlungsempfänger und Gläubiger-Identifikationsnummer.
Vorbelegt sind Platzhalter (*Musterverein e.V.*, *Sparkasse Musterstadt*, IBAN `DE123456789`, BIC `ABCDEFGH`,
Gläubiger-ID `DE98ZZZ09999999999`), die vor dem ersten Export ersetzt werden müssen.

![Kontodaten des Vereins](../images/de/38-einst-kontodaten.png)

Über den Link *Mandatsänderung* wird eine Mandatsänderung des Zahlungsempfängers erfasst.

> **Hinweis**
> Eine Mandatsänderung ist nötig, wenn sich Mandatsdaten seit dem letzten Einzug geändert haben.

![Mandatsänderung des Zahlungsempfängers](../images/de/50-mandatsaenderung-empfaenger.png)

### Mandatsverwaltung

Hier wird festgelegt, wie die Mandatsreferenz aufgebaut ist.

![Mandatsverwaltung](../images/de/39-einst-mandatsverwaltung.png)

> **Hinweis**
> Eine einmal erstellte Mandatsreferenz sollte nicht mehr geändert werden. Wird sie doch geändert, ist eine
> Mandatsänderung nötig.

Eine Mandatsreferenz besteht aus drei Abschnitten. Die Mindestlänge wird in den Einstellungen festgelegt.

| Abschnitt 1 | Abschnitt 2 | Abschnitt 3 |
|---|---|---|
| Stellen 1 bis x | Stellen x+1 bis y | Stellen y+1 bis z |
| Präfix | Nullstellen | laufende Nummer |

- **Präfix**: Kann für drei Fälle unterschiedlich vergeben werden: Familien (z. B. `FAM`), Mitglieder, die selbst
  zahlen (z. B. `MIT`), und Mitglieder mit einem anderen Zahlungspflichtigen (z. B. `ZAL`). Ein Präfix ist nicht
  Pflicht, und die Präfixe müssen sich nicht unterscheiden.
- **Nullstellen**: Ist die Mindestlänge noch nicht erreicht, wird mit Nullen aufgefüllt.
- **Laufende Nummer**: Der Wert eines Datenbankfelds mit eindeutigem Inhalt, z. B. Mitgliedsnummer oder Benutzer-ID.

| | Beispiel 1 | Beispiel 2 |
|---|---|---|
| Mindestlänge | 10 | 5 |
| Präfix | FAM | MITGLIED |
| Laufende Nummer | 566 | 723 |
| Mandatsreferenz | `FAM0000566` | `MITGLIED723` |

### Ansichtsdefinitionen

Hier werden die Spalten (Profilfelder) der Ansichten *Beitragszahlungen*, *Mandatsverwaltung*, *Fälligkeitsdatum* und
*Rechnung* festgelegt.

![Ansichtsdefinitionen](../images/de/40-einst-ansichtsdefinitionen.png)

### Übersichts-Widget

Das Widget auf der Übersichtsseite von Admidio. Ob und wann es angezeigt wird, wird in den Admidio-Einstellungen
festgelegt (*Übersicht Erweiterungen*); der Button *Widget-Einstellungen öffnen* führt direkt dorthin. Mehr dazu im Kapitel
[Ablauf einer Beitragsberechnung](09-ablauf.md#übersichts-widget).

### Änderungshistorie

Admidio protokolliert alle Änderungen an Profildaten. Bei Arbeiten mit dem Plugin (z. B. einer Neuberechnung) kann
das Protokoll dadurch stark wachsen. Hier kann die Protokollierung für das Plugin vorübergehend ausgesetzt werden.

![Änderungshistorie](../images/de/51-einst-aenderungshistorie.png)

### Voreinstellung Rollenauswahl

Für die Seiten Neuberechnung, Beitragszahlungen, Fälligkeitsdatum und Mitgliedsnummern erzeugen kann hier die
*Rollenauswahl* vorbelegt werden.

![Voreinstellung Rollenauswahl](../images/de/52-einst-rollenauswahl.png)

### Deinstallation

Die Deinstallation löscht in der **aktuellen Organisation**

- die Zugriffsrolle,
- die Konfiguration,
- die E-Mail-Texte sowie
- die Profilfelder und Kategorien des Plugins mit allen darin gespeicherten Daten

und deaktiviert das Plugin anschließend für diese Organisation. Der Menüpunkt bleibt erhalten. Profilfelder und
Kategorien, die noch in einer anderen Organisation verwendet werden (z. B. die Kontodaten), bleiben ebenfalls
erhalten. Nach der Rückfrage zeigt das Plugin eine Liste aller Löschvorgänge an.

Das Plugin selbst wird unter *Administration → Erweiterungen* entfernt (siehe
[Entfernen](01-installation.md#entfernen)).

![Deinstallation](../images/de/41-einst-deinstallation.png)

> **Achtung**
> Gelöschte Mitgliederdaten (z. B. IBAN oder Mitgliedsnummer) können nicht wiederhergestellt werden!

## Sicherheit

### Zugriffsberechtigung für Einstellungen

Hier können zusätzlich zur Rolle *Administrator* weitere Rollen für die Einstellungen berechtigt werden. Zur Auswahl
stehen die aktiven Rollen der Organisation ohne die Teilnehmerrollen von Veranstaltungen.

**In untergeordneten Organisationen erlauben** erscheint nur für Administrator/innen der übergeordneten
Organisation. Ist es eingeschaltet, dürfen Administrator/innen untergeordneter Organisationen das Plugin für ihre
Organisation aktivieren (siehe [Mehrere Organisationen](01-installation.md#mehrere-organisationen)). Standard: aus.

![Zugriffsberechtigung für Einstellungen](../images/de/03-einst-sicherheit.png)

---

[← Menü Extras](07-menue-extras.md) · [Inhalt](README.md) · [Weiter: Ablauf einer Beitragsberechnung →](09-ablauf.md)
