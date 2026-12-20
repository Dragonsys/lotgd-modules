# Email from petitions

`classic-lotgd/mailfrompetition.php` · **Category:** Administrative · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** None
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
Lets staff answer a petition by real email from the petition viewer. It also logs petition status changes and sent emails as comments on the petition.

## What it does
- **Viewing a petition** (`viewpetition.php?op=view`): adds "Email this user" under Actions.
- **Compose page**: finds the email address. For a logged-in author it uses the account's address and warns if the address written in the petition body differs. For anonymous petitions it extracts the first address from the body. A form shows the From address (`adminname`/`adminmail`), To, the CC list, a subject (default "Your petition"), and a body prefilled with a signature and the original petition text.
- **Send**: sends an HTML email to the address, CC'd to `adminmail` (and `ccmail` if set). It then adds "/me mailed concerning this petition" to the petition's commentary (`pet-<id>`).
- When a petition's status is changed (`setstat`), it adds "/me moved this petition to category '<status>'" to the petition commentary.

## Settings
| Setting | Description | Default |
|---|---|---|
| adminmail | Admin email | (empty) |
| adminname | Admin Name (Sender) | (empty) |
| ccmail | CC Emails (comma-separated, no leading comma) | (empty) |

## Player preferences
None.

## Hooks
- `footer-viewpetition`: adds the email nav and logs status changes.
- `petition-status`: registered, but the module adds nothing there. It calls this hook itself to get the status names.

## Database & files
- Reads `petitions` and `accounts`. Writes commentary via `injectcommentary`.
- Sends mail through `lib/sendmail.php` `send_email()`, which is a Shinobi Legends core library (standard 1.1.x has no `lib/sendmail.php`).

## Notes
- `run()` does not check superuser flags; it relies on the nav only being offered in the petition viewer.
- The recipient address travels in a hidden form field, so the sender (staff) can change it.
- Multiple CC addresses in `ccmail` are passed as one key, so whether they all get the mail depends on `send_email()`.
- Page title is "Fixed Navs", a copy-paste leftover.
