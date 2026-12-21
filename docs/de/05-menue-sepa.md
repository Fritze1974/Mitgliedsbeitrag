# 5. Menü SEPA

[← Menü Beiträge](04-menue-beitraege.md) · [Inhalt](README.md) · [Weiter: Menü Rechnung →](06-menue-rechnung.md) · 🇬🇧 [English](../en/05-menu-sepa.md)

Im Menü **SEPA** sind alle Funktionen für die Lastschrift zusammengefasst: Fälligkeitsdatum, Export,
Vorabinformation, Mandatsreferenzen erzeugen und Mandate bearbeiten.

<!-- Bild folgt später: ![Menü SEPA](../images/de/13-menue-sepa.png) -->

> **Wichtiger Hinweis**
> Fälligkeitsdatum, Export und Vorabinformation setzen eine abgeschlossene Beitragsberechnung voraus.

Alle Daten, die die SEPA-Funktionen erzeugen, wie Mandatsreferenz, Mandatsdatum oder Sequenztyp, können nachträglich
im Profil eines Mitglieds geändert werden. Eine solche Änderung von Hand sollte gut überlegt sein: Jede SEPA-Funktion
baut auf einer anderen auf und setzt bestimmte Daten voraus. So kann z. B. ein Fälligkeitsdatum nur gesetzt werden,
wenn Mandatsreferenz und Mandatsdatum vorhanden sind.

Eine Datei herunterladen oder Vorabinformationen versenden geht erst, wenn mindestens ein Fälligkeitsdatum gesetzt
ist.

> **Wichtiger Hinweis**
> Mit der Einstellung *Fälligkeitsdatum für alle* (*→ Einstellungen – Export & Kommunikation – SEPA*) kann ein
> Fälligkeitsdatum auch ohne IBAN und Mandatsdaten gesetzt werden. So kann der Platzhalter `#due_day#` in
> E-Mail-Benachrichtigungen verwendet werden, um z. B. Zahlungsaufforderungen an Mitglieder zu senden, die nicht am
> Lastschriftverfahren teilnehmen.

## Sequenztypen

Das Plugin kennt diese Sequenztypen (Lastschrifttypen):

| Typ | Bedeutung | englisch | im Profilfeld *Sequenztyp* |
|---|---|---|---|
| FRST | Erstlastschrift | first direct debit sequence | leer |
| RCUR | Folgelastschrift | recurrent direct debit sequence | `RCUR` |
| FNAL | letzte Lastschrift | final direct debit sequence | `FNAL` |
| OOFF | Einmallastschrift | one-off direct debit sequence | `OOFF` |

Ein leeres Profilfeld *Sequenztyp* bedeutet für das Plugin FRST. Wird ein Bezahlt-Datum gesetzt, während ein
Fälligkeitsdatum eingetragen und der Sequenztyp leer ist, wird daraus dauerhaft RCUR. Danach lässt sich der
Sequenztyp nur noch ändern

- über eine Mandatsänderung (bei einem Bankwechsel wieder FRST),
- unter *→ SEPA – Fälligkeitsdatum* oder
- im Profil des Mitglieds.

## Fälligkeitsdatum

**Fälligkeitsdatum** öffnet die Ansicht, in der das Fälligkeitsdatum gesetzt wird. Angezeigt werden Mitglieder mit
Beitrag, Mandatsreferenz, Mandatsdatum und IBAN, deren Beitrag noch nicht bezahlt ist (mit *Fälligkeitsdatum für alle*
auch Mitglieder ohne IBAN und Mandatsdaten).

![Ansicht Fälligkeitsdatum mit gesetzten Daten](../images/de/14-faelligkeitsdatum.png)

1. Oben das **Fälligkeitsdatum** wählen.
2. Unter **Sequenztyp** wählen, ob beim Setzen zugleich ein Sequenztyp eingetragen wird (*nicht ändern*, RCUR, FNAL,
   OOFF oder FRST).
3. Mit dem **Filter** alle Mitglieder, nur die mit oder nur die ohne Fälligkeitsdatum anzeigen; optional über die
   Rollenauswahl einschränken.
4. Die Checkbox eines Mitglieds anklicken: Das Datum wird eingetragen; ein vorhandenes Datum wird entfernt. Über die
   Checkbox im Tabellenkopf (*Alle ändern*) gilt das für alle angezeigten Mitglieder.

> **Hinweis**
> Alle Fälligkeitsdaten auf einmal löscht *→ Einstellungen – Beiträge – Löschen – Nur Fälligkeitsdatum*.

## Export

**Export** erstellt die SEPA-XML-Datei oder die Kontrolldatei. Die Tabelle zeigt je Fälligkeitsdatum die Anzahl der
Mitglieder für FRST, RCUR, FNAL und OOFF. Kombinationen ohne Mitglieder lassen sich nicht anklicken. Ohne
Fälligkeitsdaten meldet das Plugin, dass der Download erst danach möglich ist.

![Export mit Fälligkeitsdaten und Sequenztypen](../images/de/15-sepa-export.png)

1. Eine oder mehrere Kombinationen aus Fälligkeitsdatum und Sequenztyp markieren.
2. *XML-Datei* oder *Kontrolldatei* wählen.
3. *Exportdatei erstellen* anklicken.

### XML-Datei

Das Format der XML-Datei wird unter *→ Einstellungen – Export & Kommunikation – SEPA* gewählt: **pain.008.001.08**
(Standard) oder **pain.008.001.02**. Welches Format Ihre Bank oder Ihr Homebanking-Programm annimmt, erfahren Sie dort.

Werden mehrere Kombinationen gewählt, entsteht eine XML-Datei mit mehreren Zahlungsblöcken (`PmtInf`), z. B.
`sepa_2026-03-01-RCUR_2026-03-01-FRST.xml`. Wird nur eine Kombination gewählt, enthält die Datei genau einen
Zahlungsblock, z. B. `sepa_2026-03-01-RCUR.xml`. Der Dateiname beginnt mit dem unter *SEPA* eingestellten Namen.

> **Hinweis**
> Manche Banken und Homebanking-Programme lesen XML-Dateien mit mehreren Zahlungsblöcken nicht ein. Im Zweifel je
> Fälligkeitsdatum und Sequenztyp eine eigene Datei erstellen.

Liegt ein Konto außerhalb von EU/EWR (z. B. Schweiz), ist ein BIC nötig. Fehlt er, bricht die Erstellung mit einem
Hinweis auf das Konto ab.

### Kontrolldatei

Die Kontrolldatei enthält dieselben Daten wie die XML-Datei, nur besser lesbar, als XLSX oder CSV (Einstellung unter
*SEPA*). Ihr Aufbau ist fest vorgegeben.

## Vorabinformation

Über **Vorabinformation** werden SEPA-Vorabinformationen versendet oder als Datei für Serienbriefe erstellt.

![Ansicht Vorabinformation](../images/de/16-vorabinformation.png)

1. Oben das **Fälligkeitsdatum** wählen, für das informiert werden soll.
2. Die Mitglieder markieren.
3. *Export* erstellt eine Datei (XLSX oder CSV) für Serienbriefe; *E-Mail* öffnet das Nachrichtenmodul.

> **Hinweis**
> Vor einer Lastschrift muss der Zahlungsempfänger den Zahlungspflichtigen über den geplanten Einzug informieren
> (Vorabinformation, englisch Pre-Notification). Die Frist ergibt sich aus der Vereinbarung mit dem Mitglied, ohne
> Vereinbarung sind es 14 Kalendertage. Das kann auch durch einen Vertrag oder eine Rechnung geschehen, die mehrere
> Fälligkeitstermine und die Beträge enthält.
>
> Ändert sich der Betrag einer Folgelastschrift, ist eine neue Vorabinformation nötig.
>
> Vorabinformationen gehen grundsätzlich an den Kontoinhaber. Ist seine Adresse nicht bekannt, wird ersatzweise das
> Mitglied informiert, mit der Bitte, die Information weiterzugeben.

Den Nachrichtentext mit Platzhaltern legen Sie unter
*→ Einstellungen – Export & Kommunikation – E-Mail-Benachrichtigungen* fest.

- **Ein Mitglied markiert:** Die Nachricht geht nur an eine Person, der Text enthält bereits die echten Angaben.
- **Mehrere Mitglieder markiert:** Der Text enthält Platzhalter. Sie werden für jede Person erst beim Abschicken
  ersetzt.

<!-- Bild folgt später: ![Nachricht an mehrere Mitglieder mit Platzhaltern](../images/de/17-vorabinformation-mail.png) -->

## Mandatsreferenzen erzeugen

**Mandatsreferenzen erzeugen** erstellt Mandatsreferenzen nach den Vorgaben unter
*→ Einstellungen – System – Mandatsverwaltung*. Standardmäßig für alle Mitglieder mit IBAN, die noch keine
Mandatsreferenz haben; über die Rollenauswahl nur für bestimmte Rollen.

Nach dem Aufruf erscheint zuerst eine Voransicht. Erst mit *Speichern* werden die neuen Mandatsreferenzen gespeichert.

![Voransicht der Mandatsreferenzen](../images/de/18-mandatsreferenzen.png)

## Mandate bearbeiten

Unter **Mandate bearbeiten** wird ein Mandatsdatum gesetzt oder eine Mandatsänderung durchgeführt.

![Ansicht Mandate](../images/de/19-mandate.png)

- **Mandatsdatum setzen:** Oben das Datum wählen und beim Mitglied die Checkbox anklicken. Ein einmal gesetztes
  Mandatsdatum kann nur noch über *Profil bearbeiten* geändert werden. Der Filter zeigt alle Mitglieder, nur die mit
  oder nur die ohne Mandatsdatum.
- **Mandatsänderung:** über das Bearbeiten-Symbol in der Zeile des Mitglieds.

<!-- Bild folgt später: ![Mandatsänderung eines Zahlungspflichtigen](../images/de/20-mandatsaenderung.png) -->

> **Hinweis**
> Eine Mandatsänderung ist nötig, wenn sich Mandatsdaten seit dem letzten Einzug geändert haben, z. B. eine neue IBAN
> bei derselben Bank, ein Wechsel zu einer anderen Bank oder eine neue Mandatsreferenz. Ein neues Mandat ist dafür
> nicht nötig. Die bisherigen Werte landen in *Ursprüngliche IBAN*, *Ursprüngliche Bank* bzw.
> *Ursprüngliche Mandatsreferenz* und werden mit dem nächsten Bezahlt-Datum geleert.

---

[← Menü Beiträge](04-menue-beitraege.md) · [Inhalt](README.md) · [Weiter: Menü Rechnung →](06-menue-rechnung.md)
