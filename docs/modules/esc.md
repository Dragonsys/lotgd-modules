# Email String Creator

`classic-lotgd/esc.php` · **Category:** Administrative · **Version:** 1.0 · **Author:** Chris Vorndran
**Requires:** None
**Source:** esc.zip from dragonprime-reborn.ca

## Summary
Megauser tool that lists every player's e-mail address as one comma-separated string, for pasting into a mail client to send a mass e-mail.

## Resurrection compatibility
**Not planned for conversion.** A small staff helper that only lists e-mail addresses.

## What it does
- Superuser Grotto, "Actions" section: "Email String Creator" (only for SU_MEGAUSER).
- Form: order by account id or random, and a limit (default 200; blank or 0 = all).
- Output: the count and a comma-separated list of distinct non-empty `emailaddress` values.

## Settings
None.

## Player preferences
None.

## Hooks
- `superuser` – grotto link for megausers.

## Database & files
Reads `accounts.emailaddress`.

## Notes
- The page itself (`runmodule.php?module=esc`) does not re-check SU_MEGAUSER; it relies on the grotto link only being offered to megausers (forced navigation blocks others).
- The POSTed `limit` is put into the SQL `LIMIT` unescaped (megauser-only input), and the full SQL is echoed with `debug()`.
- Displays all player e-mail addresses on screen; consider privacy rules before using.
