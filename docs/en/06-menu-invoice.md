# 6. Menu Invoice

[← Menu SEPA](05-menu-sepa.md) · [Contents](README.md) · [Next: Menu Tools →](07-menu-tools.md) · 🇩🇪 [Deutsch](../de/06-menue-rechnung.md)

If a fee is not collected by SEPA direct debit, the menu **Invoice** creates files with data for invoices. Payment
requests can also be sent by email.

## Invoice details

> **Note**
> Only members with a fee but **without** an IBAN are listed here.

![View Invoice details](../images/en/21-invoice-details.png)

The columns (profile fields) shown are set under *→ Preferences – System – View definitions*. The columns **Email**
and **AccHolder's e-mail** should always be shown. The **Filter** shows all members, only those with or only those
without an email address.

### Export

*Export* creates a file with data for mail merge from the **marked members**. File name and file type (XLSX or CSV)
are set under *→ Preferences – Export & Communication – Invoice*. The structure of the file is fixed.

### Email

*Email* opens the messages module for the marked members with the text from
*→ Preferences – Export & Communication – Email notifications – Invoice e-mail text*.

> **Note**
> Admidio can have any number of email profile fields. When sending through the checkboxes and *Email*, the plugin
> first checks whether there is an email address of the account holder and sends to it. Otherwise it sends to the
> member's normal email address. Further addresses are not used.
>
> Further email addresses can be shown as columns under *→ Preferences – System – View definitions – Invoice*. Then
> they can be used through the envelope icon.

- **One member marked:** the message goes to one person only; the text already contains the real data.
- **Several members marked:** the text contains placeholders. They are replaced for each person only when the message
  is sent.

<!-- Bild folgt später: ![Payment request in the messages module](../images/en/22-invoice-mail.png) -->

---

[← Menu SEPA](05-menu-sepa.md) · [Contents](README.md) · [Next: Menu Tools →](07-menu-tools.md)
