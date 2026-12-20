# Manual Payment Entry

`classic-lotgd/manualpayment.php` · **Category:** Administrative · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** None
**Source:** manualpayment0.zip from dragonprime-reborn.ca

## Summary
Admin tool for recording donations received outside PayPal (cash, bank transfer) in the payment log, so donation points can be credited the normal way. Also warns admins about unprocessed payments.

## Resurrection compatibility
**Works on Resurrection v1.1.0, with one part lost.** Payment log page it hooks into is removed and its staff flag can't be granted; core still credits paylog rows. Details: Hooks `header-paylog` and links to `paylog.php` (`manualpayment.php:14,52`), but `paylog.php` is removed (404). It checks `SU_EDIT_PAYLOG` (`manualpayment.php:48`), which the user editor no longer offers (`lib/user_editor.php:125,174-176`). `check_su_access` needs the actual bit (`lib/su_access.php:7`). The `paylog` table still exists (`lib/all_tables.php:432`), and `donators.php` still credits a paylog txnid passed by GET (`donators.php:29-34`, `lib/admin_authority.php:222-247`). A port can move the nav and use another flag. (Core file paths are in the Resurrection v1.1.0 source.)

## What it does
- **Payment log page:** admins with the Edit Paylog flag get an "Enter Manual Payment" nav.
- **Form:** player acctid, player name, currency (prefilled from the game's PayPal currency), amount, fee/tax and a "Processed (points credited)" checkbox. Submitting inserts a `paylog` row with transaction type "manual_entry", a txn id of "Manual Entry <date> <admin login>", status completed.
- If "processed" is unticked the acctid is cleared, so the paylog's normal "unprocessed" handling credits points by name (the form notes say to leave acctid empty when points should be given).
- **Superuser grotto:** for Edit Paylog admins, shows a red "There are N unprocessed payments!" banner if any payments this calendar month are unprocessed.
- The run page calls `check_su_access(SU_EDIT_PAYLOG)`.

## Settings
None.

## Player preferences
None.

## Hooks
- `header-paylog`: adds the manual entry link.
- `header-superuser`: unprocessed-payment warning.

## Database & files
Inserts into core table `paylog` (positional VALUES with 11 columns, so it depends on the core column order).

## Notes
- POST fields (amount, fee, name, acctid) go into the INSERT unescaped. Only paylog admins can reach it, so this is a robustness issue: a name with an apostrophe makes the insert fail.
