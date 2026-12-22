# Membership fee for Admidio – manual

🇬🇧 **English** · 🇩🇪 [Deutsch](../de/README.md)

This manual describes **version 7.0.0-beta.5** of the plugin **Membership fee** (plugin ID `membershipfee`) for
Admidio 6. It is meant for treasurers, boards and Admidio administrators.

**Membership fee** calculates membership fees from role memberships and exports them as a SEPA XML file or as a list
(XLSX, CSV). The plugin does not send a SEPA XML file to the bank itself. Use a home banking program for that, e.g.
Jameica/Hibiscus. Some banks also accept the file on a USB stick.

The pictures were taken in a test installation with the invented **Turnverein Beispielhausen e. V.**. Names,
addresses, IBANs and amounts are invented. Colours and fonts in your Admidio may look slightly different depending on
the theme.

## Contents

1. [Installation, access, update and removal](01-installation.md)
2. [Contribution roles](02-contribution-roles.md)
3. [Contribution calculation](03-contribution-calculation.md)
4. [Menu Fees](04-menu-fees.md)
5. [Menu SEPA](05-menu-sepa.md)
6. [Menu Invoice](06-menu-invoice.md)
7. [Menu Tools and Help](07-menu-tools.md)
8. [Preferences](08-preferences.md)
9. [Workflow of a fee calculation and overview widget](09-workflow.md)

## How the plugin works

Fee calculation and export are two separate steps.

1. First the fees are calculated from the role memberships and saved in the profile data of the members. The plugin
   creates the profile fields it needs when it is enabled. Once saved, the calculation is finished. Fee, fee period or
   sequence type can be changed in a member's profile at any time.
2. For the export the plugin reads the saved data (e.g. fee and due date) from the profile fields of all members.
   Nothing is recalculated. The data can then be exported as a SEPA XML file or as a list (XLSX, CSV).

Because the fees are derived from role memberships, the plugin knows several types of roles. They are called
**contribution roles** below:

- **Age-based roles**: the fee depends on the member's age.
- **Family roles**: one common fee for a family or group; one member is the payer. A special form are **multiplier
  roles**, where the fee of the role is not added but used as a multiplier.
- **Fixed-fee roles**: fees for departments, honorary members, young people and so on.

In addition there are **individual contributions**, e.g. to charge electricity or water consumption.

## Who does what?

| Who | Typical person | May |
|---|---|---|
| member of the access role | treasurer | all pages of the plugin: calculate, set due dates, export, send emails |
| also allowed to use the preferences | treasurer without administrator rights | the preferences through *Tools → Preferences* |
| administrator | webmaster | install and enable the plugin, preferences under *Administration → Preferences → Extensions*, repeat the setup |
| every logged-in member | – | see their own fee and payment status in the overview widget |

How access works in detail is described in the chapter [Installation](01-installation.md#access-and-roles).

## Terms

- **Contribution role** – a role with a fee and a fee period. Only such roles count for the calculation.
- **Payer** – the person a calculated fee is assigned to; for family roles one member of the family.
- **Account holder** – the person who owns the account. The field stays empty if the member owns the account.
- **Payment date (Paid)** – marks a paid fee. It triggers follow-up actions (e.g. FRST becomes RCUR).
- **Due date** – the day a direct debit is to be collected. No export without a due date.
- **Sequence type** – type of direct debit: first (FRST), recurrent (RCUR), final (FNAL), one-off (OOFF).
- **Mandate reference and mandate date** – identifier and date of a member's SEPA mandate.
- **Creditor identifier** – the identifier of the club as the creditor of direct debits.
- **Access role** – the role *Access to the Membership Fee Plugin*, which the plugin creates in every organisation.

## Notation

References to menu items of the plugin look like this: *→ Menu – Item*, e.g. *→ Fees – Contribution payments*.
The preferences of the plugin are part of the Admidio preferences under *Administration → Preferences → Extensions*,
in the sections *Membership Fee: …*. References to them look like this: *→ Preferences – Section – Card*, e.g.
*→ Preferences – Roles – Family roles*.

## More information

- Source code and versions: [github.com/rmbinder/Mitgliedsbeitrag](https://github.com/rmbinder/Mitgliedsbeitrag)
- Changes of version 7: [CHANGELOG.md](https://github.com/rmbinder/Mitgliedsbeitrag/blob/v7.0/CHANGELOG.md)
- Demo: [admidiopluginsdemo.r-m-b.de](http://admidiopluginsdemo.r-m-b.de/)

## Foreword by the author

In autumn 2010 the chairman of my local sports club asked me whether I would take over the post of secretary. After a
short time to think it over, I agreed. The job included managing the members and calculating the membership fees.

There was a membership management program, but although I had been working in IT for 30 years, I could not get on
with it. Several functions could only be reached through special, undocumented key combinations.

So I looked for another program and found Admidio. In 2011 the plugin **Membership fee** already existed in
version 1.0.1. With the consent of its author, Gerald Lutter, I took it over and have kept developing it ever since.

In 2012 the plugin was completely reworked and got an accordion menu. In 2013 came the next big step: **Membership
fee** was extended with SEPA functions. At that time there were very few SEPA-capable programs, and hardly any free
ones. Later the accordion menu was replaced by a menu as known from Excel, Word or LibreOffice: a drop-down menu in
which you pick a single command that opens the matching page.

**Membership fee** is different from other programs. This is mainly because it uses Admidio's role structure to
calculate the fees: in Admidio a role can have a fee and a fee period, and the plugin evaluates these. **Membership
fee** was developed from scratch; no other program served as a model.

Rainer M. Binder

---

Membership fee for Admidio · © rmb · [GPL-2.0-only](https://github.com/rmbinder/Mitgliedsbeitrag/blob/master/LICENSE)
