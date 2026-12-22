# Mail Downloader 1.1.1nb

`classic-lotgd/mail_download.php` · **Category:** Mail · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** None (needs the FPDF library and Shinobi Legends' mail hooks; works with mailarchive)
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
Adds a "Grab checked as PDF" button to the mailbox (and the mail archive) that downloads the checked messages as a PDF file.

## Resurrection compatibility
**Not planned for conversion.** I decided not to convert the PDF download button.

## What it does
- Inbox and mail archive forms get a "Grab checked as PDF" button.
- When pressed, the checked message ids (`msg[]`) are loaded with sender and recipient names. A PDF with one page per message (From/To/Date heading, plain-text body) is sent as the download `Shinobimails.pdf`, and the script stops.
- Works for the normal inbox (`mail` table) and for the mailarchive module's table (`mailarchive`).

## Settings
None (only a title row).

## Player preferences
None.

## Hooks
- `mailform`, `mailform-archive`: add the PDF submit button. `mailform` is a Shinobi Legends core hook; `mailform-archive` comes from the mailarchive module.
- `header-mail`, `header-mailarchive`: build and send the PDF when `pdf_mail` was posted.

## Database & files
- Reads `mail` or `mailarchive` and `accounts`.
- Needs `fpdf/fpdf.php` (the FPDF library) under the game root. It is not in the archive or this repo and must be installed separately. The font path is hard-coded to `/var/www/html/naruto/fpdf/font/` unless `FPDF_FONTPATH` is already defined.

## Notes
- **Security:** the posted `msg[]` ids are joined straight into `WHERE messageid IN (...)` with no escaping or casting, so it is SQL-injectable. There is also no check that the messages belong to the player, so any player can download anyone's mail by posting other message ids.
- `require_once('fpdf/fpdf.php')` runs on every hook call, including just drawing the button, so the mailbox breaks with a fatal error if FPDF is missing.
- The header page is built on one FPDF object, which is then replaced by a new one, so the header text ("Mail Protocol for …", with the Shinobi Legends URL) never appears.
- The date label says "GMT +1" whatever the server time zone is.
