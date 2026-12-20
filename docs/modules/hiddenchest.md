# Hidden Chest

`classic-lotgd/hiddenchest.php` · **Category:** Forest Events · **Version:** 1.0 · **Author:** Eth
**Requires:** None
**Source:** hiddenchest.zip from dragonprime-reborn.ca

## Summary
A forest event that gives the player a private chest in the woods for storing gold and gems that survives dragon kills (with a chance to forget it). The deposit/withdraw form accepts negative numbers, which creates unlimited gold and gems.

## What it does
- **Finding a chest**: forest event with chance `chestchance` (default 25) for players with at least `dkreq` dragon kills (1) who have no chest, while the server-wide pool `chests` (10) is above 0. Finding one takes a chest from the pool.
- **Using it**: once owned, the forest gets "Seek Out Chest", which offers deposit or withdraw forms:
  - Deposit gold/gems up to `goldlimit` (1000) and `gemslimit` (10) total stored.
  - Withdraw up to what is stored.
- **Dragon kill**: the stored gold and gems are kept, unless a `dklose`% roll (default 25) makes the player forget the chest. They then lose it and its contents, and the chest returns to the pool.
- New-day reminder message for chest owners.

## Settings
| Setting | Description | Default |
|---|---|---|
| chestchance | Event chance of finding a chest (0–100) | 25 |
| dklose | Chance of losing the chest on a DK (0–100) | 25 |
| dkreq | DKs needed to own a chest | 1 |
| chests | Chests left in the forest (pool) | 10 |
| goldlimit | Gold limit per chest | 1000 |
| gemslimit | Gems limit per chest | 10 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| hiddenchest | Has found a chest | No |
| hiddengold | Gold in chest | 0 |
| hiddengems | Gems in chest | 0 |

## Hooks
- Event hook `forest` (chance from `hiddenchest_test()`: `chestchance`, or 0 if not eligible).
- `forest`: "Seek Out Chest" link.
- `dragonkill`: chance to lose the chest.
- `newday`: reminder.
- `village`: registered but unused.

## Database & files
None. Readme: `modules/hiddenchest/readme.txt`.

## Notes
- **Exploit:** the POST amounts are only checked against upper limits. Depositing a negative amount (e.g. -100000 gold) passes all checks and adds gold/gems to the player while making the chest balance negative; withdrawing negative amounts works similarly. Gold and gems can be created without limit.
- `case forest:` is an unquoted constant; on PHP 8 this is a fatal error, so the finding event breaks.
- The forest link checks an undeclared pref `seenchest` that is never set.
