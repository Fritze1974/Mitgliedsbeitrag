# 4. Menu Fees

[← Contribution calculation](03-contribution-calculation.md) · [Contents](README.md) · [Next: Menu SEPA →](05-menu-sepa.md) · 🇩🇪 [Deutsch](../de/04-menue-beitraege.md)

## The start page of the plugin

The menu entry *Membership fee* opens the start page. All functions are reached through the menus at the top:
**Fees**, **SEPA**, **Invoice**, **Tools** and **Help**.

Below the menu the current state of the fee calculation is shown: *Total sum*, *Already paid* and *Not yet received*,
each with the number of members in brackets.

![Start page of the plugin with the state of the fee calculation](../images/en/05-start-page.png)

## Menu Fees

The menu **Fees** contains the main functions: Remapping, Recalculation, Individual contributions, Contribution
payments and Membership fee analysis.

<!-- Bild folgt später: ![Menu Fees](../images/en/06-menu-fees.png) -->

## Remapping

**Remapping** redistributes all members of age-based roles to these roles according to their age (see
[Age-based roles](02-contribution-roles.md)).

A preview with the old and new role of each member is shown first. Only *Save* stores the new role memberships.

![Preview of the remapping](../images/en/07-remapping.png)

> **Note**
> If the age-based roles have gaps or overlaps, the remapping stops. A missing birthday of a member is reported. If all
> members are already in the right role, the plugin says that no remapping is needed.

## Recalculation

**Recalculation** recalculates the membership fees. The preview shows the new and the previous fee with the fee text
for each member.

![Preview of the recalculation with the filter bar](../images/en/08-recalculation.png)

The filter bar lets you change before saving:

| Setting | Values |
|---|---|
| Role selection | no selection: all contribution roles; otherwise only the selected roles |
| Mode | **Standard**: an existing fee (except 0) is not changed · **Overwrite**: existing entries are deleted and replaced · **Add up**: fees are added up and the fee text is extended |
| Range | **All** members or only members who have **not paid** yet |

Clicking *Recalculation* calculates again with the changed values. Only *Save* stores the new fees. If the page is
opened again in the same session, it shows the last calculated result; it only calculates anew after a click on
*Recalculation*.

> **Note**
> If the calculation is limited to certain roles through the role selection, the mode also applies only to these
> roles. The role selection can be preset under *→ Preferences – System – Default roll selection*.

## Individual contributions

**Individual contributions** calculates individual fees (see
[Individual contributions](02-contribution-roles.md)). The menu item only appears once the module is enabled under
*→ Preferences – Roles – Individual contributions* (default: disabled).

A preview is shown first. Only *Save* stores the new fees.

<!-- Bild folgt später: ![Preview of the individual contributions](../images/en/09-individual-contributions.png) -->

> **Note**
> Always calculate individual contributions after the fee calculation. Their fee text is appended to an existing fee
> text.

## Contribution payments

When a fee has been paid, this is recorded under **Contribution payments** by saving the payment date.

![Contribution payments](../images/en/10-contribution-payments.png)

1. Use the **Filter** to show all members, only those *with paid-date* or only those *without paid-date*; optionally
   limit them through the role selection.
2. Set the date under *paid on*.
3. Mark the members and click *Save date*. An existing payment date is not overwritten. *Delete date* removes it
   again.

> **Important**
> Setting a payment date
> - deletes an existing due date,
> - sets the sequence type to RCUR if none was entered so far (i.e. FRST) and a due date was set, and
> - empties the fields of a mandate change (*Original mandate reference*, *Original IBAN*, *Original bank*).

> **Note**
> *→ Preferences – Fees – Delete – Paid-date only* deletes all payment dates at once.

### Payment reminder

If a fee has not been paid, a reminder can be sent by email with a predefined text. The text is set under
*→ Preferences – Export & Communication – Email notifications – Contribution payments e-mail message*.

For this, the view Contribution payments must show at least one column with a profile field of type email (see
[View definitions](08-preferences.md#view-definitions)). Clicking an email address opens the messages module with the
predefined text.

<!-- Bild folgt später: ![Payment reminder in the messages module](../images/en/11-payment-reminder.png) -->

## Membership fee analysis

The **Membership fee analysis** gives a quick overview of the expected membership fees, separated into

- **Members' fees**: from the profile data of the payers (fee, paid, account data) and
- **Fees of membership roles**: according to the plugin's help text from the entries in the setup, not from the
  entries of the individual roles in the database.

<!-- Bild folgt später: ![Membership fee analysis](../images/en/12-fee-analysis.png) -->

---

[← Contribution calculation](03-contribution-calculation.md) · [Contents](README.md) · [Next: Menu SEPA →](05-menu-sepa.md)
