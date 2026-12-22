# Visa Login (formerly Superuserlogin)

`classic-lotgd/visalogin.php` · **Category:** Administrative · **Version:** 1.0 · **Author:** Catscradler, modified by Oliver Brendel
**Requires:** None
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
Adds a separate "Entry for staff members" login page so staff, and players given a "visa" pref, can log in when the home page hides the login form because the server is full.

## Resurrection compatibility
**Not planned for conversion.** I have no plans to convert this staff login page.

## What it does
- **Home page**: a "Staff Entry" nav section with "Entry for staff members".
- That page (reachable while logged out) shows a copy of the standard login form posting to `login.php`, with two hidden fields: `visalogin` and `force=1` (the latter for the forgottenpasswordblocker module).
- On login (`check-login`), if `visalogin` was posted, the account must have the `hasvisa` pref, or (with setting `superuser` on) any superuser flag other than grotto-only. Otherwise the session user is cleared and the player is sent back to `index.php` with "You do not have a visa".
- Calls `visalogin-visaused` (with acctid and superuser flags) so other modules can, for example, count or charge visa logins. The source comments suggest pairing it with a lodge item that sells visas.

## Settings
| Setting | Description | Default |
|---|---|---|
| superuser | All superusers can use the extra entrance without a visa | 1 (yes) |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| hasvisa | Has this user a visa? | 0 |

## Hooks
- `header-home` – adds the staff entry link.
- `check-login` – enforces the visa when the form's hidden field is present.

## Database & files
Reads `module_userprefs` and `module_settings` directly. Uses core `lib/md5.js` for the client-side password hashing.

## Notes
- Sets `allowanonymous` so the login page can be viewed while logged out.
- The visa check only runs when the hidden `visalogin` field is posted. Stock 1.1.x `login.php` itself does not enforce the "server full" limit (only the home page hides the form), so anyone can still log in while the server is full by posting to `login.php` without that field. The module is a convenience, not an access control.
- `visalogin-visaused` is called on every login, not just visa logins.
