# Bank w/Gem interest

`classic-lotgd/bankgems.php` · **Category:** Village · **Version:** 1.0 · **Author:** Harry Balzitch
**Requires:** None
**Source:** bankgems.zip from dragonprime-reborn.ca

## Summary
Adds gem deposits and withdrawals to the bank, daily gem interest, and a flat extra gold interest. The default gem interest is extremely generous (see Notes).

## Resurrection compatibility
**Not planned for conversion.** I'm not converting this bank add-on.

## What it does
- **Bank**: "Gems > Withdraw Gems / Deposit Gems" navs, and a line showing gems in the bank.
  - Deposit or withdraw any number of gems (0 or blank = all). Amounts are cast to positive integers and checked against what the player has.
  - The module's bank page repeats the core bank's gold navs (withdraw, deposit, loan, transfer).
- **New day**:
  - if the player has any gold in the bank: + level × `goldint` gold (default 2 per level);
  - if the player has any gems in the bank: + level × `gemint` gems (default 2 per level), capped at the number of gems already banked.

## Settings
| Setting | Description | Default |
|---|---|---|
| goldint | Extra gold interest (× level) | 2 |
| gemint | Daily gem interest (× level) | 2 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| bankgems | Gems in the bank | 0 |

## Hooks
- `footer-bank`: gem navs and balance.
- `newday`: interest.

## Database & files
None.

## Notes
- **Balance:** gem interest is a flat level × 2 gems per day, capped only by the banked amount, so small balances double every day (e.g. a level-10 player with 20 banked gems gains 20 gems daily). Consider setting `gemint` to 0 or a much lower value.
- The confirmation messages show the gems in hand from before the transaction.
- The Banking Eagle module looks for `gemsaccount` / `gemsinbank` prefs in this module, which do not exist here (this module uses `bankgems`), so the two do not work together.
