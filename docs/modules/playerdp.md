# Donation Points for Everybody

`classic-lotgd/playerdp.php` · **Category:** Administrative · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** None
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
A megauser tool to give every account the same number of donation points at once, with a system mail to each.

## Resurrection compatibility
**Not planned for conversion.** The same donation-point grant as `alldp`, which adds the missing request check.

## What it does
- **Grotto** (megausers only): "Donation Points for Everybody" under Mechanics.
- The page lists all accounts, then shows a form with subject, body and points (default 200).
- Submitting sends every account a system mail with the subject and body plus "(You have received N donation points)", then adds N to `donation` for all accounts and reports the number of rows affected.

## Settings
None.

## Player preferences
None.

## Hooks
- `superuser`: adds the nav for SU_MEGAUSER.

## Database & files
Updates the core `accounts.donation` column.

## Notes
- The UPDATE uses the literal table name `accounts` without `db_prefix()`, so it fails on installs with a table prefix. The mails are still sent.
- There is no confirmation step. It applies to every account, including locked and staff accounts, and sends one mail per account in a single request.
- `run()` does not check superuser flags itself and relies on the Grotto navigation.
- The list selects `name as pos` but prints `$row['name']`, so the Name column is empty and the "Position" column shows the name.
