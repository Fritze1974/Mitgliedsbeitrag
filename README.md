<img src="docs/images/banner-en.webp" alt="Membership fee for Admidio 6: calculate fees from roles, create SEPA direct debits" width="100%">

# Membership fee for Admidio (membershipfee)

🇬🇧 **English** · 🇩🇪 [Deutsch](README.de.md)

[![Admidio 6](https://img.shields.io/badge/Admidio-6.x-0c3550)](https://www.admidio.org)
[![PHP 8.2+](https://img.shields.io/badge/PHP-8.2%2B-777bb4)](https://www.php.net)
[![License: GPL-2.0-only](https://img.shields.io/badge/License-GPL--2.0--only-blue)](LICENSE)

Membership fee calculates membership fees based on a member's role affiliations.

Membership fee is a plugin for the online membership management system Admidio (https://www.admidio.org) and cannot be
used without it.

From the fees it creates SEPA direct debit files, invoice data and pre-notifications.

**Version 7.0.0-beta.5** · plugin ID `membershipfee` · for Admidio 6 · author: rmb

Full manual with pictures: [English](docs/en/README.md) · [Deutsch](docs/de/README.md)
(online: [fritze1974.github.io/Mitgliedsbeitrag](https://fritze1974.github.io/Mitgliedsbeitrag/)). In the plugin,
*Help → Documentation* leads there.

---

## Contents

1. [Features](#features)
2. [Requirements](#requirements)
3. [Installation](#installation)
4. [Updating from version 6.x](#updating-from-version-6x)
5. [Updating within version 7](#updating-within-version-7)
6. [Access and roles](#access-and-roles)
7. [Several organisations](#several-organisations)
8. [Preferences](#preferences)
9. [Overview widget](#overview-widget)
10. [Default values and languages](#default-values-and-languages)
11. [Removing](#removing)
12. [Change history](#change-history)
13. [License](#license)

---

## Features

- **Fee calculation from roles:** every role with a fee and a fee period is a contribution role. The plugin knows
  age-based roles, family roles (also as multiplier roles) and fixed-fee roles.
- **Pro rata fees** when a member joins or leaves during the year, based either on the accession date or on the role
  membership.
- **Individual contributions** with a basic and a consumption amount, e.g. for electricity or water.
- **Contribution payments** with a payment date, payment reminder by email and a fee analysis.
- **SEPA direct debit:** due date, sequence types FRST/RCUR/FNAL/OOFF, XML file in the format `pain.008.001.08`
  (default) or `pain.008.001.02`, control file, pre-notification by email or as a file, mandate references and mandate
  changes.
- **Invoice data** as XLSX or CSV for mail merge, and payment requests by email.
- **Tools:** generate membership numbers, update family roles, copy profile data, tests and an overview of roles.
- **Overview widget:** every member sees their own fee and payment status on the Admidio start page.
- **Several organisations:** every organisation has its own configuration, its own profile fields for fee and mandate
  and its own access role.

The plugin does not send a SEPA XML file to the bank itself. Use a home banking program for that, e.g.
Jameica/Hibiscus. Some banks also accept the file on a USB stick.

## Requirements

- **Admidio 6.0** or later (for Admidio 5 use version 6.x of the plugin)
- **PHP 8.2** or later
- MySQL/MariaDB or PostgreSQL (like Admidio)

## Installation

1. Upload the ZIP file of the plugin under *Administration → Extensions*. Alternatively copy the folder
   `membershipfee` to `plugins/`. Afterwards `plugins/membershipfee/plugin.json` exists.
2. Admidio installs the plugin, creates the table `adm_plugin_preferences` (`db_scripts/install.sql`) and the menu
   entry **"Membership fee" under "Extensions"** (icon `bi-currency-euro`). For a pre-release such as
   `7.0.0-beta.5` Admidio shows a warning first; confirm it with *Install*.
3. When the plugin is **enabled**, it sets up the current organisation by itself:
   - the configuration with default values,
   - the categories *Account data*, *Membership fee*, *Membership* and *Mandate* with their profile fields (IBAN,
     BIC, bank, account holder, fee, fee text, paid, due date, mandate reference, mandate date, sequence type,
     membership number, accession and so on),
   - the role **"Access to the Membership Fee Plugin"** with the enabling person as member. This role is entered under
     *Visible to* of the menu entry.
4. Under *Administration → Preferences → Extensions*, in the sections *Membership Fee: …*, enter the basic settings,
   above all the **account details** of the club (the preset values are placeholders) and the **mandate management**.
5. Create contribution roles and test the basic functions once, see
   [First settings and test](docs/en/01-installation.md#first-basic-settings).

If profile fields, the access role or the menu entry are missing later, the plugin repeats the setup as soon as an
administrator opens the menu entry. The page `modules/install_db.php` also compares the expected with the existing
profile fields and creates missing ones.

## Updating from version 6.x

Version 6.x was installed in the folder `MembershipFee` or `mitgliedsbeitrag`. From version 7 on the folder and the
plugin ID are written in lower case: `membershipfee`. Admidio does not rename the old folder.

1. Make a backup of the database and of the folder `adm_my_files`.
2. Update Admidio to version 6. The update moves the old plugin folder from `adm_plugins/` to `plugins/`.
3. In the plugin manager the old plugin is listed under *Incompatible plugins* because it has no `plugin.json`.
   Remove it with the trash icon. The confirmation says that all data of the plugin are deleted, but only the old files
   are removed. Configuration, profile fields with all member data, access role, email texts and menu entry are kept.
4. Upload this version. It detects the existing installation (entries starting with `PMB__` in
   `adm_plugin_preferences`) and takes it over. The old menu entry keeps *Visible to*; its URL is corrected to the new
   folder.
5. In every further organisation that used the plugin, enable it once as well.

If the old plugin is removed only after this version was uploaded, Admidio disables the new version at the same time.
Enable it again in the plugin manager; nothing is lost.

## Updating within version 7

Upload the new ZIP file in the plugin manager and replace the installed plugin. Admidio runs the necessary update
steps. Preferences and member data are kept.

## Access and roles

Who may use the plugin is set in the menu entry *Membership fee* under **"Visible to"** (*Administration → Menu*).
The plugin checks this on every page, also when a page is opened directly through the address bar.

| Who | May |
|---|---|
| members of a role under *Visible to* (normally the access role) | open all pages of the plugin: calculate, export, send emails, change profile data |
| everybody, if **no** role is entered under *Visible to* | nobody except administrators |
| administrators | the preferences under *Administration → Preferences → Extensions*; repeat the setup of an organisation through the menu entry |
| roles under *Membership Fee: Security → Access permission for preferences* | the preferences as well, in the plugin under *Tools → Preferences* |

Further persons get access by being added to the access role. The role may be renamed; the plugin remembers its ID.

## Several organisations

- Every organisation enables the plugin by itself and gets its own configuration, its own profile fields for fee,
  membership and mandate and its own access role. The account data (IBAN, BIC, account holder …) are shared by all
  organisations.
- In a **child organisation** the plugin can only be enabled if the parent organisation allows it: there, under
  *Membership Fee: Security → Access permission for preferences*, switch on **"Allow in child organizations"**
  (default: off). Otherwise the plugin refuses to be enabled and shows a message.

## Preferences

### Plugin settings in Admidio

In the plugin manager or under *Administration → Preferences → Overview extensions*:

| Setting | Default |
|---|---|
| Who the widget is released for (`membershipfee_plugin_enabled`: disabled, enabled, for logged-in users only) | for logged-in users only |
| Show widget | Always (other values: Only while the fee is unpaid, Never) |

### Preferences of the plugin

Under *Administration → Preferences → Extensions* in five sections; every card has its own *Save*:

| Section | Cards |
|---|---|
| Membership Fee: Fees | Contribution settings, Tests, Delete |
| Membership Fee: Roles | Age-based roles, Family roles, Multiplier roles, Advanced role editing, Appointment selection, Individual contributions |
| Membership Fee: Export & Communication | SEPA, Invoice, Email notifications, System notification |
| Membership Fee: System | Account details, Mandate management, View definitions, Overview widget, Change history, Default roll selection, Uninstall |
| Membership Fee: Security | Access permission for preferences (in the parent organisation also "Allow in child organizations") |

Details in the chapter [Preferences](docs/en/08-preferences.md).

## Overview widget

On the Admidio overview page a logged-in member sees their fee, the fee text, the payment method (direct debit with a
partly masked IBAN, or invoice/bank transfer), the payment date and the due date. Members without an own fee, e.g.
honorary members or family members whose fee is paid by someone else, never see the widget.

## Default values and languages

Language files exist for German (`de.xml` informal, `de-DE.xml` formal), English, French, Dutch, Norwegian, Romanian
and Spanish.

Default values that the plugin writes to the database come from the language files, in the language that is active at
that moment:

- the default settings in `src/configdata.php` (fee text prefix and suffix, family role prefix and description,
  example bank and account holder, invoice file name, mandate reference prefixes), written when the plugin is first
  started or a setting is added;
- the descriptions of the profile fields the plugin creates (`src/Service/Installation.php`);
- the e-mail texts, written when they are first shown.

These language keys start with `PLG_MEMBERSHIPFEE_DEFAULT_`. Once written, a value belongs to the organisation:
changing the language later does not change it. The default fee text prefix contains the current year. Values that end
up in SEPA files only use characters allowed there.

The payment information ID in the SEPA XML file (`PLG_MEMBERSHIPFEE_SEPA_PAYMENT_ID`) is also taken from the language
files.

## Removing

- *Membership Fee: System → Uninstall* deletes the access role, the configuration, the email texts and the profile
  fields and categories **of the current organisation** and disables the plugin there. The menu entry is kept.
- *Administration → Extensions → Remove* deletes the access roles, the configuration and the email texts of **all**
  organisations. The profile fields with the member data are deleted as well, unless another installed plugin uses them
  (currently `cashbook`). Admidio shows which case applies before removing. A role that cannot be deleted is written to
  the log.

Deleted member data such as IBAN or membership number cannot be restored. Make a backup of the database first. If you
want to keep the data, only **disable** the plugin.

## Change history

The changes of version 7.0.0 (Admidio 6) are listed in [CHANGELOG.md](CHANGELOG.md).
The [change history](https://www.admidio.org/dokuwiki/doku.php?id=de:plugins:mitgliedsbeitrag#aenderungshistorie)
provides detailed information about the bug fixes and improvements in each version.

## License

Membership fee for Admidio · © rmb

Free software under the **GNU General Public License, version 2** (`GPL-2.0-only`), see [LICENSE](LICENSE).
