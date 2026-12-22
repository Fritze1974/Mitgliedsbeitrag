# 7. Menu Tools and Help

[← Menu Invoice](06-menu-invoice.md) · [Contents](README.md) · [Next: Preferences →](08-preferences.md) · 🇩🇪 [Deutsch](../de/07-menue-extras.md)

The menu **Tools** contains all further administration tasks: Generate membership numbers, Update family roles,
Copying, Tests and Overview of roles.

![Menu Tools](../images/en/23-menu-tools.png)

> **Note**
> The preferences are part of the Admidio preferences under *Administration → Preferences → Extensions*. The menu item
> **Preferences** under *Tools* only exists for persons without administrator rights whose role was authorised under
> [Access permission for preferences](08-preferences.md#access-permission-for-preferences). Administrators do not see
> it.

## Generate membership numbers

**Generate membership numbers** creates membership numbers for active members of the current organisation who do not
have one yet. The role selection can limit this to certain roles.

- **Formatting**: up to three segments: prefix, serial number (`#`) and suffix, e.g. `DEU###GYMN` gives `DEU001GYMN`,
  `DEU002GYMN` … Every change of the prefix restarts the serial number.
- **Fill in gaps**: gaps in the existing membership numbers are filled.

A preview is shown first. Only *Save* stores the new membership numbers. If all members already have a number, the
plugin says so. If a membership number exists twice, it stops.

![Preview of new membership numbers](../images/en/24-membership-numbers.png)

## Update family roles

**Update family roles** compares fee, fee period and description of the family roles with the values under
*→ Preferences – Roles – Family roles*.

A preview is shown first; differences are printed in bold. Only *Save* stores the new data.

![Preview of Update family roles](../images/en/25-update-family-roles.png)

## Copying

**Copying** copies the contents of profile fields from one member to another.

1. Choose **Source** and **Target**.
2. Under *Choice* tick the profile field of the source and then the profile field of the target. The copy is made when
   the target is ticked.

Profile fields with different data types (e.g. date and text) cannot be copied.

![Copying profile data](../images/en/26-copying.png)

## Tests

**Tests** do not affect the fee calculation. They only check certain data. Each test can be enabled or disabled under
*→ Preferences – Fees – Tests*.

| Test | What is checked |
|---|---|
| Age-based roles | whether the age ranges of the age-based roles have gaps or overlaps |
| Role membership (age-based roles) | whether a member is in several groups of age-based roles (e.g. in the group `%` and in the group `&` at the same time) |
| Role membership (mandatory) | whether a member is in at least one mandatory contribution role |
| Role membership (exclusion) | whether a member is in roles that exclude each other |
| Family roles | whether the members of a family role meet the test conditions (age and number) |
| Account details | whether street, post code and city of the account holder are filled when an account holder is entered |
| Mandate management | whether mandate reference and mandate date exist when IBAN and fee are entered |
| IBAN test | whether the check digits of the IBAN are correct |
| BIC test | whether a BIC exists where it is required, and whether it is well formed |

> **Note on account details**
> If the member is the account holder, the field *Account holder* must stay **empty**. Then only the IBAN is entered;
> BIC and bank are optional.
>
> If account holder and member are different persons, also enter:
> - first and last name of the account holder
> - street and house number
> - post code
> - city

**BIC test** in detail:

1. Is there a BIC? For payments outside the EU/EEA the BIC is still required (according to the plugin currently
   Switzerland, Monaco, San Marino, Jersey, Guernsey, Isle of Man, Saint Pierre and Miquelon).
2. Is the BIC well formed? A BIC consists of a 4-character bank code, a 2-character country code, a 2-character
   location code and an optional 3-character branch code.

![Result of the tests](../images/en/27-tests.png)

Examples of test conditions that are not met:

![Role membership (mandatory) listing members without a mandatory role](../images/en/54-tests-mandatory.png)

![Mandate management and BIC test with errors found](../images/en/53-tests-failures.png)

## Overview of roles

The **Overview of roles** shows all contribution roles with the number of their members. It also shows whether the
plugin recognises a role as an age-based role, a family role or another contribution role (fixed-fee role). If there
are no contribution roles yet, the page says so.

![Overview of roles](../images/en/28-overview-of-roles.png)

## Menu Help

Under **Help** you find

- **Menu**: short information on every menu item,
- **Documentation**: this manual (in German for a German user interface, otherwise in English),
- **About Membership fee**: name, version and date of the plugin.

![Menu Help](../images/en/29-menu-help.png)

---

[← Menu Invoice](06-menu-invoice.md) · [Contents](README.md) · [Next: Preferences →](08-preferences.md)
