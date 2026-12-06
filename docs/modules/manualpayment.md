# Manual Payment Entry

`modules/manualpayment.php` · **Category:** Administrative · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** None
**Source:** manualpayment0.zip from dragonprime-reborn.ca

## Summary
Admin tool for recording donations received outside PayPal (cash, bank transfer) in the payment log, so donation points can be credited the normal way. Also warns admins about unprocessed payments.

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
