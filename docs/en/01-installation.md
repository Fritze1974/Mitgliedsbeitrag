# 1. Installation, access, update and removal

[← Contents](README.md) · [Next: Contribution roles →](02-contribution-roles.md) · 🇩🇪 [Deutsch](../de/01-installation.md)

Version 7 of the plugin runs on Admidio 6.0 or later with PHP 8.2 or later, on MySQL/MariaDB or PostgreSQL. For
Admidio 5 use version 6.x. From version 7 on the folder and the plugin ID are written in lower case:
`membershipfee`.

## New installation

1. In Admidio, upload the ZIP file of the plugin under *Administration → Extensions*. Alternatively copy the folder
   `membershipfee` to `plugins/` and install the plugin there.
2. Admidio installs the plugin and creates the table `adm_plugin_preferences` and the menu entry **Membership fee**
   under *Extensions*. For a pre-release (e.g. `7.0.0-beta.5`) Admidio shows a warning first, which you confirm with
   *Install*.
3. **Enable** the plugin for the organisation. The plugin then sets up the organisation by itself:
   - the configuration with default values in the table `adm_plugin_preferences`,
   - the categories and profile fields (see below),
   - the role *Access to the Membership Fee Plugin* (below: **access role**) with the enabling person as member. This
     role is entered under *Visible to* of the menu entry.
4. Every further organisation enables the plugin by itself and gets its own setup (see
   [Several organisations](#several-organisations)).

![Plugin manager with Membership fee installed](../images/en/01-plugin-manager.png)

If profile fields, the access role or the menu entry are missing later, the plugin repeats the setup as soon as an
administrator opens the menu entry *Membership fee*. This also works when *Visible to* currently only contains the
access role of another organisation.

### Profile fields created

| Category | Profile fields | applies to |
|---|---|---|
| Account data | IBAN, BIC, Bank, Account holder, AccHolder's street, AccHolder's post code, AccHolder's location, AccHolder's e-mail, Original IBAN, Original bank | all organisations |
| Membership | Membership number, Accession | per organisation |
| Membership fee | Paid, Fee, Contributory text, Sequence type, Due date | per organisation |
| Mandate | Mandate reference, Mandate date, Original mandate reference | per organisation |

> **Note**
> The page *Installation* (`modules/install_db.php`) compares the expected with the existing profile fields
> (target/actual comparison) and, after a confirmation, creates missing fields and categories.

## Access and roles

Who may use the plugin is set by the menu entry *Membership fee* (*Administration → Menu*, field **Visible to**). The
plugin checks this on every page, also when a page is opened directly through the address bar of the browser, e.g.
`…/plugins/membershipfee/modules/payments.php`.

![Menu entry Membership fee with the access role under "Visible to"](../images/en/02-menu-visible-to.png)

- Members of a role under *Visible to* may open all pages of the plugin. Normally the access role is entered there.
  Further persons are simply added to the access role.
- If **no** role is entered under *Visible to*, only administrators may use the plugin.
- Administrators are not authorised automatically. They also need a role under *Visible to*; that is why the
  enabling person is a member of the access role from the start.
- The access role may be renamed. The plugin remembers its ID. When taking over version 6, it recognises the old role
  by its name in every language of the plugin.

The **preferences** of the plugin are part of *Administration → Preferences → Extensions*, which only administrators
can open. Further roles are authorised under *→ Preferences – Security – Access permission for preferences*; they reach
the preferences in the plugin through *→ Tools – Preferences*.

## Several organisations

If Admidio uses several organisations:

- Every organisation enables the plugin by itself. Configuration, access role, email texts and the profile fields of
  the categories *Membership*, *Membership fee* and *Mandate* exist per organisation. The *Account data* are shared by
  all organisations.
- There is only one menu entry. *Visible to* therefore contains the access roles of all organisations that enabled the
  plugin.
- In a **child organisation** the plugin can only be enabled if the parent organisation allows it. To do so, switch on
  **Allow in child organizations** in the parent organisation under
  *→ Preferences – Security – Access permission for preferences* and save. The default is *off*. Without it the plugin
  refuses to be enabled with the message that the parent organisation has not allowed it.

![Access permission for preferences with "Allow in child organizations"](../images/en/03-pref-security.png)

## Updating from Admidio 5 (plugin version 6.x)

Version 6.x was installed in the folder `MembershipFee` (or `mitgliedsbeitrag`). Admidio does not rename the old
folder during the update.

1. Make a backup of the database and of the folder `adm_my_files`.
2. Update Admidio to version 6. The update moves the old plugin folder from `adm_plugins/` to `plugins/`.
3. In the plugin manager (*Administration → Extensions*) the old plugin `MembershipFee` is listed under
   *Incompatible plugins* because it has no `plugin.json`. Remove it with the trash icon. The confirmation says that
   all data of the plugin are deleted, but only the old files are removed. Configuration, profile fields with all member
   data, access role, email texts and menu entry are kept.
4. Upload the new version as a ZIP file. It is installed in the folder `membershipfee` and enabled. The existing
   installation is detected (entries starting with `PMB__` in `adm_plugin_preferences`) and taken over: configuration,
   profile fields with all member data, access role and email texts stay as they are, and the old menu entry keeps its
   *Visible to* setting. Its URL is corrected to the new folder.
5. In every further organisation that used the plugin, enable it once as well.

> **Note**
> If the old plugin is removed only after the new version was uploaded, Admidio disables the new version at the same
> time. Enable it again in the plugin manager. Nothing else is lost.

## Updating within version 7

Upload the new ZIP file in the plugin manager and replace the installed plugin. Admidio replaces the files and runs
the necessary update steps. Preferences and data are kept.

## Removing

- *→ Preferences – System – Uninstall* deletes the access role, the configuration, the email texts and the profile
  fields and categories **of the current organisation** and disables the plugin there. The menu entry is kept. Details
  in the chapter [Preferences](08-preferences.md#uninstall).
- *Administration → Extensions → Remove* deletes the access roles, the configuration and the email texts of **all**
  organisations. The profile fields with the member data are deleted as well, unless another installed plugin uses them
  (currently *cashbook*). Admidio shows which case applies before removing. If an access role cannot be deleted, the
  plugin writes this to the Admidio log.

<!-- Bild folgt später: ![Confirmation when removing in the plugin manager](../images/en/04-remove-warning.png) -->

> **Attention**
> Deleted member data (e.g. IBAN or membership number) cannot be restored. Make a backup of the database first. If you
> want to keep the data, only disable the plugin.

## First basic settings

After the installation a few basic settings are needed under *Administration → Preferences → Extensions*:

- **Fees – Contribution settings**: general settings such as the pro rata calculation. Every item has a short help
  text.
- **System – Account details**: the bank account and creditor identifier of the club. The preset values
  (*Sample Club*, *Sample Bank*, IBAN `DE123456789` and so on; the names depend on the language) are
  placeholders and must be replaced.
- **System – Mandate management**: choose the right *Data field for sequence number* (default: user ID). It
  determines an important part of the mandate reference. Once chosen, it should not be changed any more.
- **System – View definitions**: every column needs a content field; no field may be empty.

> **Background**
> Occasionally the IDs of profile fields are not recognised correctly during the installation. You can see this when
> the content field of some columns in the view definitions is empty. Then click *Save* once in the view definitions.

## Testing the basic functions

After the installation, test the basic functions once with a test member.

### The views

Several pages of the plugin only show members who meet certain conditions:

| Page | shows members whose … |
|---|---|
| Contribution payments | profile field *Fee* is not empty |
| Invoice details | *Fee* is not empty and who have no IBAN |
| Due date | *Fee*, *Mandate reference*, *Mandate date* and *IBAN* are filled and *Paid* is empty |
| Pre-notification | *Mandate reference*, *Mandate date*, *IBAN* and a due date are filled |

1. In the profile of a test member enter 99 under **Fee**. The start page of the plugin now shows 99 as *Total sum*,
   and *→ Fees – Contribution payments* lists exactly this member.
2. In the same profile enter a mandate reference, a mandate date and a test IBAN. The member now appears under
   *→ SEPA – Due date*. Click the checkbox in the first column; the chosen date is entered in the column *Due date*.
3. *→ SEPA – Export* now shows one row. Tick *FRST*, choose *XML file* and click *Create export file*. Then choose
   *Control file* and click *Create export file* again. The control file contains the same data as the XML file, only
   easier to read.

### Fee calculation

1. Delete the values entered in the previous section again (fee, mandate reference, mandate date, due date and so on).
2. Create a role with the fee **99** and the fee period **yearly**.
3. Add the test member to this role, run a calculation under *→ Fees – Recalculation* and save it.
4. If *→ Fees – Contribution payments* shows the calculated fee correctly, all basic functions work.

The test role can now be deleted. *→ Preferences – Fees – Delete – Delete all* removes the calculated fee.

---

[← Contents](README.md) · [Next: Contribution roles →](02-contribution-roles.md)
