# Bank Modification

`classic-lotgd/bankmod.php` · **Category:** Bank · **Version:** 1.1 · **Author:** Spider, contributions by Hex
**Requires:** None
**Source:** bankmod11.zip from dragonprime-reborn.ca

## Summary
Adds gem storage and one-click "deposit everything" buttons to the bank. Gem storage has a cap; anything above it is destroyed at the next new day.

## What it does
- **Bank**:
  - "Gems > Withdraw Gems / Deposit Gems" (hidden if `maxgems` is 0). Amounts are cast to positive integers, 0/blank means all, and are checked against what the player has.
  - "Instant Deposit": Deposit all Gold, Deposit all Gems, Deposit everything.
  - Shows the banked gem count on the main bank page.
  - Depositing above `maxgems` (default 10) gives a warning.
- **New day**: banked gems above `maxgems` are removed (logged), and the player is told on their next bank visit.
- **Character stats**: banked gems are shown in brackets after the Gems line.
- The module's bank page repeats the core gold navs (withdraw, deposit, loan, transfer).

## Settings
| Setting | Description | Default |
|---|---|---|
| maxgems | Gems that can be stored in the bank (0 = gem banking off) | 10 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| gemsinbank | Gems stored in the bank | 0 |

An undeclared pref `gemloss` flags the "gems were destroyed" message.

## Hooks
- `footer-bank`: gem and instant-deposit navs, balance message.
- `newday`: trims gems above the cap.
- `charstats`: shows banked gems.

## Database & files
None.

## Notes
- Gem banking works with the Banking Eagle module (which writes `gemsinbank` here), but see that module's doc for its balance-overwrite bug.
