# Village Idiot Pak

`classic-lotgd/villageidiot.php` · **Category:** Forest Specials · **Version:** 2.1 · **Author:** Robert
**Requires:** None
**Source:** villageidiot0.zip from dragonprime-reborn.ca

## Summary
Six short forest encounters with the Village Idiot, shown in rotation (1 through 6, then back to 1). Each can cost a little: turns, hit points or charm.

## What it does
Forest event, chance 100, single screen. Each time it fires the player sees the next encounter in the cycle:
1. **Poisonous snake** (75% bad): lose `turnlose` turns (default 1), or `hplose` HP (default 2) if the player has fewer turns.
2. **Dragon-poo mud balls** (65% bad): intended to lose `chlose` charm (default 2).
3. **Hornet nest** (70% bad): lose `hplose` HP.
4. **Falls from a tree** (75% bad): lose `hplose` HP if the player has at least that much.
5. **Skunk** (55% bad): intended to lose `chlose` charm.
6. **Berries in poison ivy** (60% bad): lose 10% of current HP if the player has at least 10.

## Settings
| Setting | Description | Default |
|---|---|---|
| turnlose | Turns to lose | 1 |
| hplose | HP to lose | 2 |
| chlose | Charm to lose | 2 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| event | Which event comes next (1-6) | 1 |

## Hooks
- Event hook `forest` (chance 100).

## Database & files
None.

## Notes
- Events 2 and 5 subtract `chlose` without the `$` and event 3 compares against `hplose` without the `$`. On PHP 7 these undefined constants become strings, so no charm is lost and the hornet check is always true; on PHP 8 they are fatal errors that stop the page.
- In event 6, `if ($randx==1 or 4)` is always true; the berry name is still correct for 2 and 3, so this is cosmetic.
- In event 1 the HP loss can bring HP to 0 or below without killing the player.
