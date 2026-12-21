# 5. Menu SEPA

[← Menu Fees](04-menu-fees.md) · [Contents](README.md) · [Next: Menu Invoice →](06-menu-invoice.md) · 🇩🇪 [Deutsch](../de/05-menue-sepa.md)

The menu **SEPA** contains all functions for direct debits: Due date, Export, Pre-notification, Create mandate
references and Edit mandate.

<!-- Bild folgt später: ![Menu SEPA](../images/en/13-menu-sepa.png) -->

> **Important**
> Due date, export and pre-notification require a completed fee calculation.

All data created by the SEPA functions, such as mandate reference, mandate date or sequence type, can be changed later
in a member's profile. Think carefully before changing them by hand: each SEPA function builds on another and needs
certain data. For example, a due date can only be set if mandate reference and mandate date exist.

Downloading a file or sending pre-notifications is only possible once at least one due date is set.

> **Important**
> With the setting *Due date for all* (*→ Preferences – Export & Communication – SEPA*) a due date can also be set
> without IBAN and mandate data. The placeholder `#due_day#` can then be used in email notifications, e.g. to send
> payment requests to members who do not take part in direct debit.

## Sequence types

The plugin knows these sequence types:

| Type | Meaning | in the profile field *Sequence type* |
|---|---|---|
| FRST | first direct debit sequence | empty |
| RCUR | recurrent direct debit sequence | `RCUR` |
| FNAL | final direct debit sequence | `FNAL` |
| OOFF | one-off direct debit sequence | `OOFF` |

An empty profile field *Sequence type* means FRST for the plugin. If a payment date is set while a due date is entered
and the sequence type is empty, it permanently becomes RCUR. After that the sequence type can only be changed

- through a mandate change (back to FRST when the bank changes),
- under *→ SEPA – Due date* or
- in the member's profile.

## Due date

**Due date** opens the view in which the due date is set. It shows members with fee, mandate reference, mandate date
and IBAN whose fee has not been paid yet (with *Due date for all* also members without IBAN and mandate data).

![View Due date with dates set](../images/en/14-due-date.png)

1. Choose the **Due date** at the top.
2. Under **Sequence type** choose whether a sequence type is entered at the same time (*not change*, RCUR, FNAL, OOFF
   or FRST).
3. Use the **Filter** to show all members, only those with or only those without a due date; optionally limit them
   through the role selection.
4. Click a member's checkbox: the date is entered; an existing date is removed. The checkbox in the table header does
   this for all members shown.

> **Note**
> *→ Preferences – Fees – Delete – Duedate only* deletes all due dates at once.

## Export

**Export** creates the SEPA XML file or the control file. The table shows the number of members for FRST, RCUR, FNAL
and OOFF per due date. Combinations without members cannot be ticked. Without due dates the plugin says that the
download is only possible after setting one.

![Export with due dates and sequence types](../images/en/15-sepa-export.png)

1. Tick one or more combinations of due date and sequence type.
2. Choose *XML file* or *Control file*.
3. Click *Create export file*.

### XML file

The format of the XML file is chosen under *→ Preferences – Export & Communication – SEPA*: **pain.008.001.08**
(default) or **pain.008.001.02**. Ask your bank or the vendor of your home banking program which format it accepts.

If several combinations are ticked, the XML file contains several payment blocks (`PmtInf`), e.g.
`sepa_2026-03-01-RCUR_2026-03-01-FRST.xml`. If only one combination is ticked, the file contains exactly one payment
block, e.g. `sepa_2026-03-01-RCUR.xml`. The file name starts with the name set under *SEPA*.

> **Note**
> Some banks and home banking programs cannot read XML files with several payment blocks. If in doubt, create one file
> per due date and sequence type.

For an account outside the EU/EEA (e.g. Switzerland) a BIC is required. If it is missing, the file is not created and
the account is named.

### Control file

The control file contains the same data as the XML file, only easier to read, as XLSX or CSV (setting under *SEPA*).
Its structure is fixed.

## Pre-notification

**Pre-notification** sends SEPA pre-notifications or creates a file for mail merge.

![View Pre-notification](../images/en/16-pre-notification.png)

1. Choose the **Due date** at the top for which members are to be informed.
2. Mark the members.
3. *Export* creates a file (XLSX or CSV) for mail merge; *Email* opens the messages module.

> **Note**
> Before a direct debit, the creditor must inform the debtor about the planned collection (pre-notification). The
> period follows from the agreement with the member; without an agreement it is 14 calendar days. This can also be done
> by a contract or an invoice listing several due dates and the amounts.
>
> If the amount of a recurrent debit changes, a new pre-notification is required.
>
> Pre-notifications go to the account holder. If the account holder's address is unknown, the member is informed
> instead and asked to pass the information on.

The message text with placeholders is set under *→ Preferences – Export & Communication – Email notifications*.

- **One member marked:** the message goes to one person only; the text already contains the real data.
- **Several members marked:** the text contains placeholders. They are replaced for each person only when the message
  is sent.

<!-- Bild folgt später: ![Message to several members with placeholders](../images/en/17-pre-notification-mail.png) -->

## Create mandate references

**Create mandate references** creates mandate references according to *→ Preferences – System – Mandate management*.
By default for all members with an IBAN who have no mandate reference yet; through the role selection only for certain
roles.

A preview is shown first. Only *Save* stores the new mandate references.

![Preview of the mandate references](../images/en/18-mandate-references.png)

## Edit mandate

**Edit mandate** sets a mandate date or records a mandate change.

![View Mandates](../images/en/19-mandates.png)

- **Set mandate date:** choose the date at the top and tick the member's checkbox. Once set, a mandate date can only be
  changed through *Edit profile*. The filter shows all members, only those with or only those without a mandate date.
- **Change of mandate:** through the edit icon in the member's row.

<!-- Bild folgt später: ![Change of mandate for a payer](../images/en/20-mandate-change.png) -->

> **Note**
> A change of mandate is needed when mandate data have changed since the last collection, e.g. a new IBAN at the same
> bank, a change to another bank or a new mandate reference. No new mandate is needed for this. The previous values
> are stored in *Original IBAN*, *Original bank* or *Original mandate reference* and are emptied with the next payment
> date.

---

[← Menu Fees](04-menu-fees.md) · [Contents](README.md) · [Next: Menu Invoice →](06-menu-invoice.md)
