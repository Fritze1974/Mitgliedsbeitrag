# 9. Workflow of a fee calculation and overview widget

[← Preferences](08-preferences.md) · [Contents](README.md) · 🇩🇪 [Deutsch](../de/09-ablauf.md)

## Requirements

- The initial settings are made (see [Installation](01-installation.md#first-basic-settings)).
- The basic functions have been tested.
- The contribution roles exist and are recognised by the plugin (*→ Tools – Overview of roles*).
- The test conditions are set under *→ Preferences – Fees – Tests*.

## Outline

1. Calculate the fees, set the due date, create the XML file and collect the fees.
2. When all fees have been collected, set the paid date. This is important because it triggers several follow-up
   actions (e.g. FRST becomes RCUR, changes of mandate are reset). When the date is set does not matter, only that it
   is set.
3. If more members join during the year, proceed in the same way: calculation, due date, collection, paid date.
4. At the end of the year, when all fees have been collected, delete the calculated fees, fee texts and due dates under
   *→ Preferences – Fees – Delete*. Then the first collection of the new year, the full collection, can start.

## Steps for a new member

1. **Add the member**: the new member is created in Admidio and already added to the contribution roles, e.g. an
   age-based role or a family role. The mandate date can be entered at the same time.
2. **Generate a membership number**: if you use membership numbers, under *→ Tools – Generate membership numbers*.
3. **Create the mandate reference**: under *→ SEPA – Create mandate references*.
4. **Enter the mandate date**: if not done yet, under *→ SEPA – Edit mandate* or in the member's profile.
5. **Remapping**: if you use age-based roles, under *→ Fees – Remapping*.
6. **Calculate the fee**: under *→ Fees – Recalculation*.
7. **Set the due date**: under *→ SEPA – Due date*.
8. **Create the XML file**: once a due date is set, under *→ SEPA – Export*.
9. **Send the pre-notification**: also only once a due date is set, under *→ SEPA – Pre-notification*.
10. **Pass on the XML file**: send the XML file to the bank with an online banking program (e.g. StarMoney or
    Jameica/Hibiscus).
11. **Finish**: set the paid date (*→ Fees – Contribution payments*). This changes the sequence type FRST to RCUR.

## Overview widget

On the Admidio overview page every logged-in member sees the current state of **their own** fee in a box of its own:

- **Fee** and **Contributory text**,
- **Payment method**: *Direct debit – the fee will be collected* with a partly masked IBAN (e.g.
  `from account DE89 •••• 3000`) if IBAN, mandate reference and mandate date are entered, otherwise
  *Pay yourself – by invoice/bank transfer*,
- **paid on**: the payment date, or a dash while unpaid,
- the due date if one is set (for direct debit as *Collected on*, otherwise as *Due date*).

![Widget on the overview page](../images/en/42-widget.png)

Under *Administration → Preferences → Overview extensions* (or in the plugin settings in the plugin manager)
administrators decide with **Show widget** whether it is shown

- **Always**,
- **Only while the fee is unpaid** (no payment date) or
- **Never**.

The plugin itself can be used in every case. By default the widget is only released for logged-in users. Members
without an own fee (e.g. honorary members or family members whose fee is paid by someone else) do not see it in any
mode.

<!-- Bild folgt später: ![Widget on a smartphone in the dark theme](../images/en/43-widget-mobile-dark.png) -->

## Where the configuration is stored

All settings are stored in the table `adm_plugin_preferences` of the Admidio database. Other plugins of the same
author use this table as well, e.g. Birthday list, FormFiller, KeyManager, Documents and DeclarationOfMembership. The
entries of Membership fee start with `PMB__`; every organisation has its own entries.

## Default values and languages

Values that the plugin writes to the database come from the language that is active at that moment:

- the default settings (fee text prefix and suffix, family role prefix and description, example bank and account
  holder, invoice file name, mandate reference prefixes), written at the first start or when a setting is added,
- the descriptions of the profile fields the plugin creates,
- the email texts, written when they are first shown.

Once written, a value belongs to the organisation; changing the language later does not change it. The default fee
text prefix contains the current year. Values that end up in SEPA files only use characters allowed there.

---

[← Preferences](08-preferences.md) · [Contents](README.md)
