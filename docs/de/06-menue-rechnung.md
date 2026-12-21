# 6. Menü Rechnung

[← Menü SEPA](05-menue-sepa.md) · [Inhalt](README.md) · [Weiter: Menü Extras →](07-menue-extras.md) · 🇬🇧 [English](../en/06-menu-invoice.md)

Wird ein Beitrag nicht per SEPA-Lastschrift eingezogen, erstellt das Menü **Rechnung** Dateien mit Daten für
Rechnungen. Außerdem können Zahlungsaufforderungen per E-Mail versendet werden.

## Rechnungsdaten

> **Hinweis**
> Hier erscheinen nur Mitglieder mit Beitrag, aber **ohne** IBAN.

![Ansicht Rechnungsdaten](../images/de/21-rechnungsdaten.png)

Welche Spalten (Profilfelder) angezeigt werden, legen Sie unter
*→ Einstellungen – System – Ansichtsdefinitionen* fest. Die Spalten **E-Mail** und **KtoInh-E-Mail** sollten immer
angezeigt werden. Der **Filter** zeigt alle Mitglieder, nur die mit oder nur die ohne E-Mail-Adresse.

### Export

*Export* erstellt aus den **markierten Mitgliedern** eine Datei mit Daten für Serienbriefe. Dateiname und Dateityp
(XLSX oder CSV) stehen unter *→ Einstellungen – Export & Kommunikation – Rechnung*. Der Aufbau der Datei ist fest
vorgegeben.

### E-Mail

*E-Mail* öffnet für die markierten Mitglieder das Nachrichtenmodul mit dem Text aus
*→ Einstellungen – Export & Kommunikation – E-Mail-Benachrichtigungen – Rechnung E-Mail-Text*.

> **Hinweis**
> In Admidio kann es beliebig viele E-Mail-Profilfelder geben. Beim Versand über die Checkboxen und *E-Mail* prüft
> das Plugin zuerst, ob eine E-Mail-Adresse des Kontoinhabers vorhanden ist, und sendet dann an diese. Sonst sendet es
> an die normale E-Mail-Adresse des Mitglieds. Weitere Adressen werden nicht berücksichtigt.
>
> Weitere E-Mail-Adressen können aber unter *→ Einstellungen – System – Ansichtsdefinitionen – Rechnung* als Spalte
> eingeblendet werden. Dann ist ein Versand über das Briefsymbol möglich.

- **Ein Mitglied markiert:** Die Nachricht geht nur an eine Person, der Text enthält bereits die echten Angaben.
- **Mehrere Mitglieder markiert:** Der Text enthält Platzhalter. Sie werden für jede Person erst beim Abschicken
  ersetzt.

<!-- Bild folgt später: ![Zahlungsaufforderung im Nachrichtenmodul](../images/de/22-rechnung-mail.png) -->

---

[← Menü SEPA](05-menue-sepa.md) · [Inhalt](README.md) · [Weiter: Menü Extras →](07-menue-extras.md)
