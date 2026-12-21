# 9. Ablauf einer Beitragsberechnung und Übersichts-Widget

[← Einstellungen](08-einstellungen.md) · [Inhalt](README.md) · 🇬🇧 [English](../en/09-workflow.md)

## Voraussetzungen

- Die Grundeinstellungen sind eingetragen (siehe [Installation](01-installation.md#die-ersten-grundeinstellungen)).
- Die Grundfunktionen wurden getestet.
- Die Beitragsrollen sind angelegt und werden vom Plugin erkannt (*→ Extras – Rollenübersicht*).
- Die Prüfbedingungen sind unter *→ Einstellungen – Beiträge – Prüfungen* festgelegt.

## Grobablauf

1. Beitragsberechnung durchführen, Fälligkeitsdatum setzen, XML-Datei erzeugen und die Beiträge einziehen.
2. Sind alle Beiträge eingezogen, das Bezahlt-Datum setzen. Das ist wichtig, weil es mehrere Folgeaktionen auslöst
   (z. B. wird FRST zu RCUR, Mandatsänderungen werden zurückgesetzt). Wann das Datum gesetzt wird, ist unwichtig, nur
   gesetzt werden muss es.
3. Treten im Laufe des Jahres weitere Mitglieder bei, wird genauso verfahren: Beitragsberechnung, Fälligkeitsdatum,
   Einzug, Bezahlt-Datum.
4. Am Ende des Jahres, wenn alle Beiträge eingezogen sind, unter *→ Einstellungen – Beiträge – Löschen* die errechneten
   Beiträge, Beitragstexte und Fälligkeitsdaten löschen. Danach kann im neuen Jahr der erste Einzug, der
   Gesamteinzug, beginnen.

## Ablaufplan für ein neues Mitglied

1. **Mitglied aufnehmen**: Das neue Mitglied wird in Admidio angelegt und dabei schon in seine Beitragsrollen
   aufgenommen, z. B. in eine altersgestaffelte Rolle oder eine Familienrolle. Das Mandatsdatum kann dabei bereits
   eingetragen werden.
2. **Mitgliedsnummer erzeugen**: Wird mit Mitgliedsnummern gearbeitet, unter *→ Extras – Mitgliedsnummern erzeugen*
   eine Mitgliedsnummer erstellen.
3. **Mandatsreferenz erstellen**: unter *→ SEPA – Mandatsreferenzen erzeugen*.
4. **Mandatsdatum eintragen**: Falls noch nicht geschehen, unter *→ SEPA – Mandate bearbeiten* oder im Profil des
   Mitglieds.
5. **Neuzuordnung**: Wird mit altersgestaffelten Rollen gearbeitet, unter *→ Beiträge – Neuzuordnung*.
6. **Beitrag berechnen**: unter *→ Beiträge – Neuberechnung*.
7. **Fälligkeitsdatum setzen**: unter *→ SEPA – Fälligkeitsdatum*.
8. **XML-Datei erzeugen**: Mit gesetztem Fälligkeitsdatum unter *→ SEPA – Export*.
9. **Vorabinformation senden**: Ebenfalls erst mit gesetztem Fälligkeitsdatum, unter *→ SEPA – Vorabinformation*.
10. **XML-Datei weitergeben**: Die XML-Datei mit einem Homebanking-Programm (z. B. StarMoney oder Jameica/Hibiscus) an
    die Bank senden.
11. **Abschließen**: Das Bezahlt-Datum setzen (*→ Beiträge – Beitragszahlungen*). Dadurch wird der Sequenztyp FRST zu
    RCUR.

## Übersichts-Widget

Auf der Übersichtsseite von Admidio sieht jedes angemeldete Mitglied in einem eigenen Kasten den aktuellen Stand
**seines eigenen** Beitrags:

- **Beitrag** und **Beitragstext**,
- **Zahlungsart**: *Lastschrift – der Beitrag wird eingezogen* mit teilweise verdeckter IBAN (z. B.
  `vom Konto DE89 •••• 3000`), wenn IBAN, Mandatsreferenz und Mandatsdatum eingetragen sind, sonst
  *Selbst zahlen – per Rechnung/Überweisung*,
- **bezahlt am**: das Bezahlt-Datum oder ein Strich, solange nicht bezahlt,
- das Fälligkeitsdatum, wenn eines gesetzt ist (bei Lastschrift als *Einzug am*, sonst als *Fälligkeitsdatum*).

![Widget auf der Übersichtsseite](../images/de/42-widget.png)

Unter *Administration → Einstellungen → Übersicht Erweiterungen* (oder in den Einstellungen des Plugins im
Plugin-Manager) legen Administrator/innen mit **Widget anzeigen** fest, ob das Widget

- **Immer** angezeigt wird,
- **Nur solange der Beitrag offen ist** (kein Bezahlt-Datum) oder
- **Niemals**.

Das Plugin selbst bleibt in jedem Fall nutzbar. Standardmäßig ist das Widget nur für angemeldete Personen
freigegeben. Mitglieder ohne eigenen Beitrag (z. B. Ehrenmitglieder oder Familienmitglieder, deren Beitrag eine andere
Person zahlt) sehen es in keinem Modus.

<!-- Bild folgt später: ![Widget auf dem Smartphone im dunklen Design](../images/de/43-widget-mobil-dunkel.png) -->

## Speicherung der Konfiguration

Alle Einstellungen werden in der Tabelle `adm_plugin_preferences` der Admidio-Datenbank gespeichert. Diese Tabelle
nutzen auch andere Plugins desselben Autors, z. B. Geburtstagsliste, FormFiller, KeyManager, Documents und
DeclarationOfMembership. Die Einträge von Mitgliedsbeitrag beginnen mit `PMB__`; jede Organisation hat ihre eigenen
Einträge.

## Standardwerte und Sprachen

Werte, die das Plugin in die Datenbank schreibt, kommen aus der Sprachdatei, die in diesem Moment aktiv ist:

- die Standardeinstellungen (Präfix und Suffix des Beitragstexts, Präfix und Beschreibung der Familienrolle,
  Beispielbank und Kontoinhaber, Dateiname der Rechnung, Präfixe der Mandatsreferenz), geschrieben beim ersten Start
  oder wenn eine Einstellung neu hinzukommt,
- die Beschreibungen der Profilfelder, die das Plugin anlegt,
- die E-Mail-Texte, geschrieben beim ersten Anzeigen.

Einmal geschrieben, gehört ein Wert der Organisation; ein späterer Sprachwechsel ändert ihn nicht. Das Standardpräfix
des Beitragstexts enthält das aktuelle Jahr (z. B. *Mitgliedsbeitrag 2026*). Werte, die in SEPA-Dateien landen,
verwenden nur dort erlaubte Zeichen.

---

[← Einstellungen](08-einstellungen.md) · [Inhalt](README.md)
