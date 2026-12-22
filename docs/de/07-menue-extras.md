# 7. Menü Extras und Hilfe

[← Menü Rechnung](06-menue-rechnung.md) · [Inhalt](README.md) · [Weiter: Einstellungen →](08-einstellungen.md) · 🇬🇧 [English](../en/07-menu-tools.md)

Über das Menü **Extras** erreichen Sie alle weiteren Verwaltungsaufgaben: Mitgliedsnummern erzeugen, Familienrollen
aktualisieren, Kopieren, Prüfungen und Rollenübersicht.

![Menü Extras](../images/de/23-menue-extras.png)

> **Hinweis**
> Die Einstellungen stehen in den Einstellungen von Admidio unter *Administration → Einstellungen → Erweiterungen*.
> Den Menüpunkt **Einstellungen** gibt es unter *Extras* nur für Personen ohne Administratorrechte, deren Rolle unter
> [Zugriffsberechtigung für Einstellungen](08-einstellungen.md#zugriffsberechtigung-für-einstellungen) berechtigt
> wurde. Administrator/innen sehen ihn nicht.

## Mitgliedsnummern erzeugen

**Mitgliedsnummern erzeugen** erstellt Mitgliedsnummern für aktive Mitglieder der aktuellen Organisation, die noch
keine haben. Über die Rollenauswahl lässt sich das auf bestimmte Rollen beschränken.

- **Formatierung**: bis zu drei Segmente: Vorsegment, laufende Nummer (`#`) und Nachsegment, z. B. `DEU###GYMN` ergibt
  `DEU001GYMN`, `DEU002GYMN` … Jede Änderung im Vorsegment beginnt die laufende Nummer neu.
- **Lücken auffüllen**: Lücken in den vorhandenen Mitgliedsnummern werden aufgefüllt.

Nach dem Aufruf erscheint zuerst eine Voransicht. Erst mit *Speichern* werden die neuen Mitgliedsnummern gespeichert.
Haben alle Mitglieder bereits eine Mitgliedsnummer, meldet das Plugin das. Ist eine Mitgliedsnummer doppelt vorhanden,
bricht es ab.

![Voransicht neuer Mitgliedsnummern](../images/de/24-mitgliedsnummern.png)

## Familienrollen aktualisieren

**Familienrollen aktualisieren** gleicht Beitrag, Beitragszeitraum und Beschreibung der Familienrollen mit den Angaben
in *→ Einstellungen – Rollen – Familienrollen* ab.

Nach dem Aufruf erscheint zuerst eine Voransicht. Unterschiede sind fett hervorgehoben. Erst mit *Speichern* werden
die neuen Daten gespeichert.

![Voransicht Familienrollen aktualisieren](../images/de/25-familienrollen-aktualisieren.png)

## Kopieren

**Kopieren** überträgt die Inhalte von Profilfeldern von einem Mitglied auf ein anderes.

1. **Quelle** und **Ziel** des Kopiervorgangs wählen.
2. Unter *Auswahl* das Profilfeld der Quelle markieren und danach das Profilfeld des Ziels. Der Kopiervorgang erfolgt
   mit dem Setzen des Hakens beim Ziel.

Profilfelder mit unterschiedlichem Datentyp (z. B. Datum und Text) lassen sich nicht kopieren.

![Kopieren von Profildaten](../images/de/26-kopieren.png)

## Prüfungen

**Prüfungen** haben keinen Einfluss auf die Beitragsberechnung. Sie prüfen nur bestimmte Daten. Jede Prüfung kann
unter *→ Einstellungen – Beiträge – Prüfungen* aktiviert oder deaktiviert werden.

| Prüfung | Was geprüft wird |
|---|---|
| Altersgestaffelte Rollen | ob es in den altersgestaffelten Rollen Lücken oder Überschneidungen bei den Altersangaben gibt |
| Rollenmitgliedschaft (Altersgestaffelte Rollen) | ob ein Mitglied in mehreren Staffelungen altersgestaffelter Rollen ist (z. B. gleichzeitig in der Staffelung `%` und in der Staffelung `&`) |
| Rollenmitgliedschaft (Pflicht) | ob ein Mitglied in mindestens einer Pflicht-Beitragsrolle ist |
| Rollenmitgliedschaft (Ausschluss) | ob ein Mitglied in Rollen ist, die sich gegenseitig ausschließen |
| Familienrollen | ob die Mitglieder einer Familienrolle die Prüfbedingungen (Alter und Anzahl) erfüllen |
| Kontodaten | ob bei eingetragenem Kontoinhaber auch dessen Straße, PLZ und Ort ausgefüllt sind |
| Mandatsverwaltung | ob Mandatsreferenz und Mandatsdatum vorhanden sind, wenn IBAN und Beitrag eingetragen sind |
| IBAN-Test | ob die Prüfziffer der IBAN stimmt |
| BIC-Test | ob ein BIC vorhanden ist, wo er nötig ist, und ob er richtig aufgebaut ist |

> **Hinweis zu den Kontodaten**
> Ist das Mitglied selbst Kontoinhaber, muss das Feld *Kontoinhaber* **leer** bleiben. Dann wird nur die IBAN
> eingetragen; BIC und Bank können, müssen aber nicht ausgefüllt sein.
>
> Sind Kontoinhaber und Mitglied verschiedene Personen, werden zusätzlich angegeben:
> - Vor- und Nachname des Kontoinhabers
> - Straße und Hausnummer
> - Postleitzahl
> - Ort

**BIC-Test** im Detail:

1. Ist ein BIC vorhanden? Bei Zahlungen außerhalb von EU/EWR ist der BIC weiterhin nötig (laut Plugin derzeit
   Schweiz, Monaco, San Marino, Jersey, Guernsey, Isle of Man, St. Pierre und Miquelon).
2. Ist der BIC richtig aufgebaut? Ein BIC besteht aus einem 4-stelligen Bankcode, einem 2-stelligen Ländercode, einem
   2-stelligen Ortscode und einem optionalen 3-stelligen Filialcode.

![Ergebnis der Prüfungen](../images/de/27-pruefungen.png)

Beispiele für nicht erfüllte Prüfbedingungen:

![Rollenmitgliedschaft (Pflicht) mit Mitgliedern ohne Pflichtrolle](../images/de/54-pruefungen-pflicht.png)

![Mandatsverwaltung und BIC-Test mit gefundenen Fehlern](../images/de/53-pruefungen-fehler.png)

## Rollenübersicht

Die **Rollenübersicht** zeigt alle Beitragsrollen mit der Anzahl ihrer Mitglieder. Hier sehen Sie auch, ob das
Plugin eine Rolle als altersgestaffelte Rolle, Familienrolle oder sonstige Beitragsrolle (Festbeitragsrolle) erkennt.
Gibt es noch keine Beitragsrollen, zeigt die Seite das an.

![Rollenübersicht](../images/de/28-rollenuebersicht.png)

## Menü Hilfe

Unter **Hilfe** gibt es

- **Menü**: Kurzinformationen zu den einzelnen Menüpunkten,
- **Dokumentation**: dieses Handbuch (bei deutscher Oberfläche auf Deutsch, sonst auf Englisch),
- **Über Mitgliedsbeitrag**: Name, Version und Stand des Plugins.

![Menü Hilfe](../images/de/29-menue-hilfe.png)

---

[← Menü Rechnung](06-menue-rechnung.md) · [Inhalt](README.md) · [Weiter: Einstellungen →](08-einstellungen.md)
