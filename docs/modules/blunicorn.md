# Black Unicorn

`classic-lotgd/blunicorn.php` · **Category:** Forest Specials · **Version:** 3.01 · **Author:** Lonnyl, converted by DaveS
**Requires:** None
**Source:** blunicorn0.zip from dragonprime-reborn.ca

## Summary
A forest event where the player must fight a Black Unicorn and can try to capture it as a mount. Install adds a "Black Unicorn" mount (attack ×1.8 for 60 rounds) that is not sold in the stables.

## What it does
- Forest event, chance `forest` (default 100) for players with at least `mindk` dragon kills.
- The encounter costs 1 forest fight immediately and the only option is to fight.
- The unicorn's attack and defence are the player's +1–3; its health is 78% of the player's current HP.
- During the fight a "Capture Black Unicorn" nav is offered. Capture works only if its HP is below 100, with a 1-in-(round(25 / level) + 3) chance (about 1 in 28 at level 1, 1 in 5 at level 15). On success the player keeps the unicorn (replacing any current mount, or choosing between them).
- **Win**: 100–500 gold, 1 gem, level × 37–99 experience, news line.
- **Loss**: death, −10% experience, all gold lost, news line.
- **Install** inserts the mount into `mounts` (category Unicorns, 19 gems, inactive in stables, 3 extra forest fights, attack ×1.8 buff for 60 rounds) and stores its id. Uninstall deletes the mount.

## Settings
| Setting | Description | Default |
|---|---|---|
| mindk | Minimum dragon kills to encounter | 0 |
| forest | Chance of the event in the forest | 100 |
| blunicorn | Mount id of the Black Unicorn (view only) | |

## Player preferences
None.

## Hooks
- Event hook `forest` – `forest` setting, 0 below `mindk`.

## Database & files
Adds and deletes a row in `mounts`.

## Notes
- Install uses `mysql_query()`, removed in PHP 7, so install fails on modern PHP.
- The victory code uses bare constants (`$session[user][level]`), fatal on PHP 8.
- Uninstall deletes the mount even if players own it.
- There is no way to avoid the fight once the event fires.
