# Donation Points for Staff

`classic-lotgd/staffdp.php` · **Category:** Administrative · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** None
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
A megauser tool that gives the same number of donation points to every staff member at once and sends each of them a system mail about it.

## Resurrection compatibility
**Not planned for conversion.** It is a megauser tool for handing out donation points to the staff, and it stays in the archive.

## What it does
- Adds **Donation Points for Staff** under Mechanics in the grotto, visible to megausers only.
- The page lists staff (name and position): accounts with any superuser flag, without the "never expire" and "give grotto" flags, and with a `desc` pref from the `stafflist` module.
- A form below takes a subject, a message body and a number of points (default 200). Submitting it mails every listed staff member (the body ends with "(You have received N donation points)") and adds N to their `donation` total.

## Settings
None.

## Player preferences
None.

## Hooks
- `superuser` – adds the grotto link for megausers.

## Database & files
Reads `accounts` and `module_userprefs` (`stafflist` / `desc`); updates `accounts.donation`.

## Notes
- Only staff with a `stafflist` description are found, so the `stafflist` module (Shinobi Legends) must be installed and filled in.
- The run function does not check superuser rights itself; only the grotto link is restricted, and forced navigation keeps others from reaching it.
- The UPDATE uses the bare table name `accounts` instead of `db_prefix('accounts')`, so it fails on installs with a table prefix (after the mails were already sent).
- There is no per-person selection and no confirmation step; the points value is cast to int, so a negative number would subtract points.
