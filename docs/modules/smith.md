# Smiythe the Smith

`classic-lotgd/smith.php` · **Category:** Forest Specials · **Version:** 1.1 · **Author:** Eric Stevens
**Requires:** None (behaviour changes if `cities` is active)

## Summary
A travelling blacksmith who, for 1 gem, tries to improve the player's weapon or armor by +1. He can also fail or damage it.

## What it does
- Appears as a travel event when `cities` is active, otherwise as a forest event (chance 100 in either place).
- The player chooses Augment Armor, Augment Weapon (1 gem each) or nothing. With no gems he sends them away.
- Already "+1" item: no change, no gem taken.
- "-1" item: always repaired for 1 gem (suffix removed, +1 dmg/def and attack/defense, value x1.33).
- Otherwise rolls 1-100: up to `improvechance` = item gets " +1" (+1 weapon damage and attack, or +1 armor def and defense, value x1.33); next `damagechance` = item gets " -1" (inverse, value x0.75); remainder = nothing happens and no gem is taken.

## Settings
| Setting | Description | Default |
|---|---|---|
| improvechance | Chance for Smiythe to improve item (0-100) | 60 |
| damagechance | Chance for Smiythe to damage item (0-100) | 10 |

The two must add up to 100 or less (enforced on save).

## Player preferences
None.

## Hooks
- `travel` (event hook): chance 100 if `cities` is active, else 0.
- `forest` (event hook): chance 100 if `cities` is not active, else 0.
- `validatesettings`: rejects improve + damage > 100.

## Database & files
None.

## Notes
- The `op` parameter is used directly as a key into `$session['user']` without checking it is `weapon` or `armor`. Only the offered weapon/armor navs are reachable (core nav enforcement), so it is a weakness in the code, not something a player can exploit.
- Does not check `wayofthehero` item levels (the salesman module does).
