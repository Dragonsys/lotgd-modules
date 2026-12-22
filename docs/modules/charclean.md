# Character Cleanup

`classic-lotgd/charclean.php` · **Category:** Administrative · **Version:** 1.0 · **Author:** Chris Vorndran
**Requires:** None
**Source:** charclean.zip from dragonprime-reborn.ca

## Summary
A superuser tool to run character expiration by hand: every account not logged in for a chosen number of days is passed to the core character cleanup.

## Resurrection compatibility
**Not planned for conversion.** The game already deletes expired accounts in its daily maintenance.

## What it does
- Grotto: "Character Cleanup" under Actions, for megausers (`SU_MEGAUSER`) only.
- A form asks for "Days since laston" (default 60) and asks for confirmation. On submit, every account with `laston` older than that and without the `NO_ACCOUNT_EXPIRATION` flag is passed to `char_cleanup($acctid, CHAR_DELETE_AUTO)`.
- Reports a count of removed accounts.

## Settings
None.

## Player preferences
None.

## Hooks
- `superuser`: Character Cleanup nav.

## Database & files
Reads `accounts`; everything else is done by core `lib/charcleanup.php`.

## Notes
- Unlike the core expiration, it ignores the separate expiry settings for new and never-logged-in characters and treats all accounts the same. Staff accounts are only protected if they have the "account never expires" flag.
- In the 1.1.x core, `char_cleanup()` cleans related data, and the caller then deletes the `accounts` row. This module never deletes from `accounts` itself, so check on a test copy whether accounts are actually removed on your core version.
- The reported count is `db_affected_rows()` from the last query run, not the number of accounts processed.
- The run function does not check the megauser flag itself and counts on the grotto link.
