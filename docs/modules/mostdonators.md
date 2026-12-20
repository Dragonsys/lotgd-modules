# Most Donators Ranking

`classic-lotgd/mostdonators.php` · **Category:** Administrative · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** None (uses the core `paylog` table)
**Source:** mostdonators.zip from dragonprime-reborn.ca

## Summary
Publicly honours the players who have donated the most real money: a top-10 "Stone of Legends" in the gardens and the single top donor named at the Veterans' Lounge fire.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. Ranks donors by PayPal payment totals; payments are disabled, so the core records none. Details: It sums amount minus fee from the paylog table. Resurrection removed payment.php and paylog.php (payments disabled, docs/CHANGES-FROM-1.1.2.md), and nothing in the core writes paylog rows any more, so the list only ever shows payments typed in by hand. (File paths are in the Resurrection v1.1.0 source.)

## What it does
- **Gardens**: a description line and "Stone of Legends > Investigate", showing the names (no amounts) of the 10 accounts with the highest total net donations (amount minus fee from `paylog`).
- **Veterans' Lounge** (`rock.php`): "The Great Fire > Sit down", where a hero names the single biggest donor as "the Greatest Of All".

## Settings
None (a commented-out settings block copied from another module remains in the source).

## Player preferences
None.

## Hooks
- `footer-gardens` (priority 50) – Stone of Legends.
- `rock` (priority 50) – Great Fire.

## Database & files
Reads `paylog` joined with `accounts` (`SUM(amount - txfee)` per account).

## Notes
- Publishes donor ranking to all players; some players may not want their donation status shown. There is no opt-out.
- Locked or deleted-character donations: rows are joined on `acctid`, so deleted accounts drop out.
