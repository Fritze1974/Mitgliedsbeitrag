# 8. Preferences

[← Menu Tools](07-menu-tools.md) · [Contents](README.md) · [Next: Workflow of a fee calculation →](09-workflow.md) · 🇩🇪 [Deutsch](../de/08-einstellungen.md)

All settings of the plugin are part of the Admidio preferences under *Administration → Preferences → Extensions*. There
are five sections: *Membership Fee: Fees*, *Membership Fee: Roles*, *Membership Fee: Export & Communication*,
*Membership Fee: System* and *Membership Fee: Security*. Each section shows its parts as cards one below the other; each
card is stored with its own *Save* button.

In addition, *Overview extensions* has an entry *Membership fee* with the setting **Show widget**
(see [Overview widget](09-workflow.md#overview-widget)).

Only administrators may open the Admidio preferences. Roles that were granted access under
*Membership Fee: Security – Access permission for preferences* reach them in the plugin under *→ Tools – Preferences*;
administrators do not see this menu item.

| Section | Cards |
|---|---|
| Membership Fee: Fees | Contribution settings, Tests, Delete |
| Membership Fee: Roles | Age-based roles, Family roles, Multiplier roles, Advanced role editing, Appointment selection, Individual contributions |
| Membership Fee: Export & Communication | SEPA, Invoice, Email notifications, System notification |
| Membership Fee: System | Account details, Mandate management, View definitions, Overview widget, Change history, Default roll selection, Uninstall |
| Membership Fee: Security | Access permission for preferences |

![Sections of the plugin under Preferences → Extensions](../images/en/30-preferences-sections.png)

## Fees

### Contribution settings

General settings for the fee calculation: prefix and suffix of the fee text, proportional fee calculation, rounding
off the fees, minimum calculated amount, names in the fee text and separators. Each item has a short help text.

![Contribution settings](../images/en/31-pref-contribution-settings.png)

### Tests

Settings for the [tests](07-menu-tools.md#tests). Each test can be enabled separately here. Some tests have their own
settings. They do not affect the fee calculation.

![Tests](../images/en/32-pref-tests.png)

**Role membership (age-based roles)**: choose which gradings are left out of the test.

**Role membership (mandatory)**: select all contribution roles of which a member must belong to at least one. Mark all
possible roles.

Example: a member must be either in an age-based role **or** in a family role **or** in the role honorary members.
Then mark *Age-based roles*, *Family roles* and *Honorary members*.

**Role membership (exclusion)**: choose which contribution roles exclude each other. If a member must not be in an
age-based role and a family role at the same time (double fee), mark *Age-based roles ./. Family roles*.

**Category selection** chooses the categories whose roles a member must basically belong to in order to be included
in the role membership tests. Without a selection this option has no effect.

**Family roles**: the test conditions for family roles. Each family role prefix can have its own condition in the
format `from*to:count`. Separate several conditions with a semicolon. The test checks whether a member of a family role
should not be in a family role with this prefix because of their age. All tests refer to the reference date of the
age-based roles.

Examples of test conditions:

| Checks for | Condition |
|---|---|
| 0 persons aged 0 to 17, 2 persons aged 18 to 59, 0 persons aged 60 to 99 | `0*17:0;18*59:2;60*99:0` |
| 0 persons aged 0 to 13, 1 person aged 14 to 17, 2 persons aged 18 to 59, 0 persons aged 60 to 99 | `0*13:0;14*17:1;18*59:2;60*99:0` |
| 0 persons aged 0 to 17, 1 person aged 18 to 59, 1 person aged 60 to 99 | `0*17:0;18*59:1;60*99:1` |
| 0 persons aged 0 to 17, 0 persons aged 18 to 59, 2 persons aged 60 to 99 | `0*17:0;18*59:0;60*99:2` |

**Extended test conditions**: the syntax is `from*to:count1:count2:…:countN`. Example: `0*14:0:2:4` checks whether the
role has 0, 2 or 4 members aged 0 to 14.

<details markdown="1">
<summary>Real-life example: the family role prefixes of the plugin author</summary>

Age limits: child 0 to 13, youth 14 to 17, adult 18 to 59, senior 60 to 99. The prefixes are German abbreviations:
ERW = adult, JUG = youth, KND = child, SEN = senior, STD = student.

| Family role prefix | Description | Condition |
|---|---|---|
| FamERW1+JUG1+0 | 1 adult + 1 youth | `0*13:0;14*17:1;18*59:1;60*99:0` |
| FamERW1+JUG1+KND1 | 1 adult + 1 youth + 1 child | `0*13:1;14*17:1;18*59:1;60*99:0` |
| FamERW1+JUG1+KND2 | 1 adult + 1 youth + 2 children | `0*13:2;14*17:1;18*59:1;60*99:0` |
| FamERW1+JUG1+SEN1 | 1 adult + 1 youth + 1 senior | `0*13:0;14*17:1;18*59:1;60*99:1` |
| FamERW1+KND1 | 1 adult + 1 child | `0*13:1;14*17:0;18*59:1;60*99:0` |
| FamERW1+KND2 | 1 adult + 2 children | `0*13:2;14*17:0;18*59:1;60*99:0` |
| FamERW1+KNDx | 1 adult + many children | `14*17:0;18*59:1;60*99:0` |
| FamERW1+SEN1 | 1 adult + 1 senior | `0*17:0;18*59:1;60*99:1` |
| FamERW1+STD1+SEN1 | 1 adult + 1 student + 1 senior | `0*13:0;14*24:1;25*59:1;60*99:1` |
| FamERW2+0 | 2 adults | `0*17:0;18*59:2;60*99:0` |
| FamERW2+ERW1+0 | 3 adults | `0*17:0;18*59:3;60*99:0` |
| FamERW2+ERW1+JUG1+0 | 3 adults + 1 youth | `0*13:0;14*17:1;18*59:3;60*99:0` |
| FamERW2+ERW1+JUG1+KNDx | 3 adults + 1 youth + many children | `14*17:1;18*59:3;60*99:0` |
| FamERW2+ERW1+JUG2 | 3 adults + 2 youths | `0*13:0;14*17:2;18*59:3;60*99:0` |
| FamERW2+ERW1+KNDx | 3 adults + many children | `14*17:0;18*59:3;60*99:0` |
| FamERW2+ERW2 | 4 adults | `0*17:0;18*59:4;60*99:0` |
| FamERW2+JUG1+0 | 2 adults + 1 youth | `0*13:0;14*17:1;18*59:2;60*99:0` |
| FamERW2+JUG1+KNDx | 2 adults + 1 youth + many children | `14*17:1;18*59:2;60*99:0` |
| FamERW2+JUG2+0 | 2 adults + 2 youths | `0*13:0;14*17:2;18*59:2;60*99:0` |
| FamERW2+JUG2+KNDx | 2 adults + 2 youths + many children | `14*17:2;18*59:2;60*99:0` |
| FamERW2+KNDx | 2 adults + many children | `14*17:0;18*59:2;60*99:0` |
| FamERW2+SEN1 | 2 adults + 1 senior | `0*17:0;18*59:2;60*99:1` |
| FamERW2+STD1 | 2 adults + 1 student | `0*13:0;14*24:1;25*59:2;60*99:0` |
| FamSEN2 | 2 seniors | `0*59:0;60*99:2` |

Setting this up the first time takes time and good planning. Example: Max Mustermann joins the club with his wife and
many children. The role **FamERW2+KNDx Mustermann Max** is created.

- Some years later one of the children becomes a youth: the role is renamed to **FamERW2+JUG1+KNDx Mustermann Max**.
- Later a second child becomes a youth: **FamERW2+JUG2+KNDx Mustermann Max**.
- Then one of the youths becomes an adult: **FamERW2+ERW1+JUG1+KNDx Mustermann Max**.

In short: a lot of work to set up, after that it almost runs by itself.

</details>

**Further tests**: account details, mandate management, IBAN test and BIC test are simply enabled or disabled.

### Delete

**Delete** removes fee, fee text, payment date or due date from the database. Each option shows the number of members
concerned.

| Option | deletes |
|---|---|
| Delete all | all fees with fee text and payment date, e.g. at the end of a fee year |
| With paid-date | only the fees (with fee text and payment date) that have a payment date |
| Without paid-date | only the fees (with fee text) that have no payment date |
| Paid-date only | only the payment date |
| Duedate only | only the due date |

![Delete](../images/en/33-pref-delete.png)

## Roles

### Age-based roles

Month offset and separators of the [age-based roles](02-contribution-roles.md#age-based-roles).

![Age-based roles](../images/en/44-pref-age-based-roles.png)

### Family roles

Prefix, fee, fee period and description of the [family roles](02-contribution-roles.md#family-roles).

![Family roles](../images/en/34-pref-family-roles.png)

### Multiplier roles

Set one or more family roles as [multiplier roles](02-contribution-roles.md#multiplier-roles).

![Multiplier roles](../images/en/45-pref-multiplier-roles.png)

### Advanced role editing

Edit fee, fee period and description of the contribution roles (except family roles). Only here can a fee with
decimals or a negative fee be entered. This is not possible under *Groups & roles*.

![Advanced role editing](../images/en/46-pref-advanced-role-editing.png)

### Appointment selection

Events can be created in Admidio's *Events* module. If registration is allowed for an event, Admidio creates a role
with the name of the event, and all participants become members of this role. In Admidio this special role cannot
have a fee or a fee period.

**Appointment selection** gives the selected events a fee of 0 and the fee period *one-off*. The plugin then
recognises them as contribution roles, and the fee can be entered under *Advanced role editing*.

![Appointment selection](../images/en/47-pref-appointment-selection.png)

### Individual contributions

Enable the module [Individual contributions](02-contribution-roles.md#individual-contributions) and add the
configurations here.

![Individual contributions with basic and consumption amount](../images/en/35-pref-individual-contributions.png)

## Export & Communication

### SEPA

| Setting | Default |
|---|---|
| XML file name (without extension) | `sepa` |
| XML file format | `pain.008.001.08` (alternative: `pain.008.001.02`) |
| Control file name and control file type | XLSX or CSV |
| Pre-notification export file name and file type | XLSX or CSV |
| Due date for all | off; allows a due date without IBAN and mandate data |

File names are entered without extension. The plugin appends due date and sequence type, e.g.
`sepa_2026-03-01-RCUR.xml`.

![SEPA with the format of the XML file](../images/en/36-pref-sepa.png)

### Invoice

File name and file type for the export of the invoice details.

![Invoice](../images/en/48-pref-invoice.png)

### Email notifications

The texts for payment reminder (*Contribution payments e-mail message*), pre-notification and payment request
(*Invoice e-mail text*). The default texts come from the language active when they are first shown. Each text consists of subject and content,
separated by the placeholders `#subject#` and `#content#`. The other placeholders are listed in the description on
the page.

![Email notifications](../images/en/37-pref-email.png)

### System notification

Admidio sends notifications when profiles change. Working with the plugin (e.g. a recalculation) can create a great
many of them. They can be suspended here for the plugin.

![System notification](../images/en/49-pref-system-notification.png)

## System

### Account details

The bank details of the club: IBAN, BIC, bank, payee and creditor's identification number. They
are preset with placeholders (*Sample Club*, *Sample Bank*, IBAN `DE123456789`, BIC `ABCDEFGH`, creditor ID
`DE98ZZZ09999999999`; the names come from the language active at the first start), which must be replaced before the
first export.

![Account details of the club](../images/en/38-pref-account-details.png)

The link *Change of mandate* records a change of mandate of the creditor.

> **Note**
> A change of mandate is required if mandate data have changed since the last collection.

![Change of mandate of the creditor](../images/en/50-payee-mandate-change.png)

### Mandate management

Set how the mandate reference is built.

![Mandate management](../images/en/39-pref-mandate-management.png)

> **Note**
> A mandate reference should not be changed once it has been created. If it is changed anyway, a change of mandate is
> required.

A mandate reference has three sections. The minimum length is set in the preferences.

| Section 1 | Section 2 | Section 3 |
|---|---|---|
| characters 1 to x | characters x+1 to y | characters y+1 to z |
| prefix | zeros | sequence number |

- **Prefix**: can differ for three cases: families (e.g. `FAM`), members paying for themselves (e.g. `MEM`) and
  members with another payer (e.g. `PAY`). A prefix is optional, and the prefixes do not have to differ.
- **Zeros**: if the minimum length is not reached yet, zeros are filled in.
- **Sequence number**: the value of a database field with unique content, e.g. membership number or user ID.

| | Example 1 | Example 2 |
|---|---|---|
| minimum length | 10 | 5 |
| prefix | FAM | MEMBER |
| sequence number | 566 | 723 |
| mandate reference | `FAM0000566` | `MEMBER723` |

### View definitions

Set the columns (profile fields) of the views *Contribution payments*, *Mandate management*, *Due date* and
*Invoice*.

![View definitions](../images/en/40-pref-view-definitions.png)

### Overview widget

The widget on Admidio's overview page. Whether and when it is shown is set in the Admidio preferences (*Overview
extensions*); the button *Open widget settings* leads there directly. See [Workflow](09-workflow.md#overview-widget).

### Change history

Admidio logs every change of profile data. Working with the plugin (e.g. a recalculation) can make the log grow a lot.
Logging can be suspended here for the plugin.

![Change history](../images/en/51-pref-change-history.png)

### Default roll selection

Preset the *Role selection* for the pages Recalculation, Contribution payments, Due date and Generate membership numbers.

![Default roll selection](../images/en/52-pref-default-role-selection.png)

### Uninstall

Uninstall deletes in the **current organisation**

- the access role,
- the configuration,
- the e-mail texts and
- the profile fields and categories of the plugin with all data stored in them

and then disables the plugin for this organisation. The menu entry is kept. Profile fields and categories still used by
another organisation (e.g. the account data) are kept as well. After
the confirmation the plugin lists everything that was deleted.

The plugin itself is removed under *Administration → Extensions* (see [Removing](01-installation.md#removing)).

![Uninstall](../images/en/41-pref-uninstall.png)

> **Attention**
> Deleted member data (e.g. IBAN or membership number) cannot be restored!

## Security

### Access permission for preferences

In addition to the role *Administrator*, more roles can be allowed to use the preferences here. The active roles of the
organisation can be chosen, without the participant roles of events.

**Allow in child organizations** is only shown to administrators of the parent organisation. If it is switched on,
administrators of child organisations may enable the plugin for their organisation (see
[Several organisations](01-installation.md#several-organisations)). Default: off.

![Access permission for preferences](../images/en/03-pref-security.png)

---

[← Menu Tools](07-menu-tools.md) · [Contents](README.md) · [Next: Workflow of a fee calculation →](09-workflow.md)
