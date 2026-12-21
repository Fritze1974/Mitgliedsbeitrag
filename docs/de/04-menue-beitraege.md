# 4. Menü Beiträge

[← Beitragsberechnung](03-beitragsberechnung.md) · [Inhalt](README.md) · [Weiter: Menü SEPA →](05-menue-sepa.md) · 🇬🇧 [English](../en/04-menu-fees.md)

## Die Startseite des Plugins

Der Menüpunkt *Mitgliedsbeitrag* öffnet die Startseite. Alle Funktionen sind über die Menüs oben erreichbar:
**Beiträge**, **SEPA**, **Rechnung**, **Extras** und **Hilfe**.

Unter dem Menü steht der aktuelle Stand der Beitragsberechnung: *Gesamtsumme*, *bereits bezahlt* und
*noch ausstehend*, jeweils mit der Anzahl der Mitglieder in Klammern.

![Startseite des Plugins mit dem Stand der Beitragsberechnung](../images/de/05-startseite.png)

## Menü Beiträge

Über das Menü **Beiträge** erreichen Sie die Hauptfunktionen: Neuzuordnung, Neuberechnung, Individualbeiträge,
Beitragszahlungen und Beitragsanalyse.

<!-- Bild folgt später: ![Menü Beiträge](../images/de/06-menue-beitraege.png) -->

## Neuzuordnung

**Neuzuordnung** verteilt alle Mitglieder altersgestaffelter Rollen anhand ihres Alters neu auf diese Rollen (siehe
[Altersgestaffelte Rollen](02-beitragsrollen.md#altersgestaffelte-rollen)).

Nach dem Aufruf erscheint zuerst eine Voransicht mit alter und neuer Rolle je Mitglied. Erst mit *Speichern* werden
die neuen Rollenzugehörigkeiten gespeichert.

![Voransicht der Neuzuordnung](../images/de/07-neuzuordnung.png)

> **Hinweis**
> Bestehen in den altersgestaffelten Rollen Lücken oder Überlappungen, bricht die Neuzuordnung ab. Fehlt bei einem
> Mitglied das Geburtsdatum, wird das gemeldet. Sind alle Mitglieder bereits in der richtigen Rolle, meldet das Plugin,
> dass keine Neuzuordnung nötig ist.

## Neuberechnung

**Neuberechnung** berechnet die Mitgliedsbeiträge neu. Die Voransicht zeigt je Mitglied den neuen und den bisherigen
Beitrag mit Beitragstext.

![Voransicht der Neuberechnung mit Filterleiste](../images/de/08-neuberechnung.png)

In der Filterleiste lassen sich vor dem Speichern ändern:

| Einstellung | Werte |
|---|---|
| Rollenauswahl | ohne Auswahl alle Beitragsrollen, sonst nur die gewählten Rollen |
| Modus | **Standard**: ein vorhandener Beitrag (außer 0 €) wird nicht verändert · **Überschreiben**: vorhandene Einträge werden gelöscht und ersetzt · **Aufsummieren**: Beiträge werden aufsummiert und der Beitragstext ergänzt |
| Umfang | **Alle** Mitglieder oder nur Mitglieder, die noch **nicht bezahlt** haben |

Ein Klick auf *Neuberechnung* rechnet mit den geänderten Werten neu. Erst mit *Speichern* werden die neuen Beiträge
gespeichert. Wird die Seite in derselben Sitzung erneut aufgerufen, zeigt sie das zuletzt berechnete Ergebnis; neu
gerechnet wird erst nach einem Klick auf *Neuberechnung*.

> **Hinweis**
> Ist die Berechnung über die Rollenauswahl auf bestimmte Rollen beschränkt, wirkt auch der Modus nur für diese Rollen.
> Eine Vorbelegung der Rollenauswahl gibt es unter *→ Einstellungen – System – Voreinstellung Rollenauswahl*.

## Individualbeiträge

**Individualbeiträge** berechnet individuelle Beiträge (siehe
[Individualbeiträge](02-beitragsrollen.md#individualbeiträge)). Der Menüpunkt erscheint erst, wenn das Modul unter
*→ Einstellungen – Rollen – Individualbeiträge* aktiviert ist (Standard: deaktiviert).

Nach dem Aufruf erscheint zuerst eine Voransicht. Erst mit *Speichern* werden die neuen Beiträge gespeichert.

<!-- Bild folgt später: ![Voransicht der Individualbeiträge](../images/de/09-individualbeitraege.png) -->

> **Hinweis**
> Individualbeiträge immer erst nach der Beitragsberechnung berechnen. Der Beitragstext der Individualbeiträge wird an
> einen bereits vorhandenen Beitragstext angehängt.

## Beitragszahlungen

Ist ein Beitrag bezahlt, wird das unter **Beitragszahlungen** vermerkt. Dabei wird das Datum des Zahltags
(Bezahlt-Datum) gespeichert.

![Beitragszahlungen](../images/de/10-beitragszahlungen.png)

1. Mit dem **Filter** wählen, ob alle Mitglieder, nur die *mit Bezahlt-Datum* oder nur die *ohne Bezahlt-Datum*
   angezeigt werden; optional über die Rollenauswahl einschränken.
2. Unter *bezahlt am* das Datum setzen.
3. Die Mitglieder markieren und *Datum speichern* anklicken. Ein vorhandenes Bezahlt-Datum wird dabei nicht
   überschrieben. Mit *Datum löschen* wird es wieder entfernt.

> **Wichtiger Hinweis**
> Das Setzen eines Bezahlt-Datums
> - löscht ein vorhandenes Fälligkeitsdatum,
> - setzt den Sequenztyp auf RCUR, wenn bisher keiner eingetragen war (also FRST) und ein Fälligkeitsdatum gesetzt
>   war, und
> - leert die Felder der Mandatsänderung (*Ursprüngliche Mandatsreferenz*, *Ursprüngliche IBAN*, *Ursprüngliche Bank*).

> **Hinweis**
> Alle Bezahlt-Daten auf einmal löscht *→ Einstellungen – Beiträge – Löschen – Nur Bezahlt-Datum*.

### Zahlungserinnerung

Wurde ein Beitrag nicht bezahlt, kann eine Erinnerung per E-Mail mit einem vordefinierten Text gesendet werden. Den
Text legen Sie unter *→ Einstellungen – Export & Kommunikation – E-Mail-Benachrichtigungen – Beitragszahlungen
E-Mail-Text* fest.

Dazu muss in der Ansicht Beitragszahlungen mindestens eine Spalte mit einem Profilfeld vom Typ E-Mail angezeigt
werden (siehe [Ansichtsdefinitionen](08-einstellungen.md#ansichtsdefinitionen)). Ein Klick auf eine E-Mail-Adresse
öffnet das Nachrichtenmodul mit dem vordefinierten Text.

<!-- Bild folgt später: ![Zahlungserinnerung im Nachrichtenmodul](../images/de/11-zahlungserinnerung.png) -->

## Beitragsanalyse

Die **Beitragsanalyse** gibt einen schnellen Überblick über die zu erwartenden Mitgliedsbeiträge, getrennt nach

- **Beiträgen der Mitglieder**: aus den Profildaten der Zahlungspflichtigen (Beitrag, Bezahlt, Kontodaten) und
- **Beiträgen der Beitragsrollen**: laut Hilfetext des Plugins aus den Einträgen im Setup, nicht aus den Einträgen
  der einzelnen Rollen in der Datenbank.

<!-- Bild folgt später: ![Beitragsanalyse](../images/de/12-beitragsanalyse.png) -->

---

[← Beitragsberechnung](03-beitragsberechnung.md) · [Inhalt](README.md) · [Weiter: Menü SEPA →](05-menue-sepa.md)
