# Block Forgotten Passwords when Maxon reached

`classic-lotgd/forgottenpasswordblocker.php` · **Category:** Administrative · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** None
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
Enforces the "max players online" limit in places core does not: it blocks logins and account e-mail validation while the server is full, and blocks self-referral sign-ups. Contains an SQL injection on the account-creation page.

## Resurrection compatibility
**Not planned for conversion.** I decided not to convert this one.

## What it does
- **Login:** on `check-login`, if the online count has reached `maxonline` (core setting; 0 = no limit), the session is cleared and the player is sent back to `home.php`, unless the login form posted `force=1`.
- **Account validation** (`create.php?op=val`, the e-mail link for new accounts or forgotten passwords): if the server is full it shows "Sorry, there are too many people online" instead.
- **Self-referral:** on `create.php` with `?r=<login>`, if the browser's `lgi` cookie equals the referrer's `uniqueid`, it shows "Selfreferral is against the server rules" and stops.
- The online count is cached in the core settings `OnlineCount` / `OnlineCountLast` for 60 seconds.

## Settings
None (uses core `maxonline` and `LOGINTIMEOUT`).

## Player preferences
None.

## Hooks
- `check-login` (priority 100): full-server login block.
- `header-create` (priority 100): self-referral check and validation block.

## Database & files
Reads `accounts`; writes core settings `OnlineCount` and `OnlineCountLast`.

## Notes
- **SQL injection:** `forgottenpasswordblocker_selfreferral()` puts `httpget('r')` straight into `WHERE login='$who'`. This runs on `create.php`, which anonymous visitors can open with any query string, so anyone can inject SQL there.
- The full-server login block is bypassed by adding a POST field `force=1`; it was meant for an admin login form (now commented out, along with a "superpoo=7" backdoor).
- `override_forced_nav` is set but the module has no run function.
