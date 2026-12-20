# Creature Weapon and Armour Drop

`classic-lotgd/creature_weapondrop.php` · **Category:** Forest · **Version:** 1.0.0 · **Author:** MarcTheSlayer
**Requires:** None
**Source:** creature_weapondrop_v1.0.0.zip from dragonprime-reborn.ca

## Summary
Lets admins give individual creatures a named weapon and/or armour that the player may pick up after defeating them. Based on Turock's itemdrop module.

## What it does
- Only for players with at least `mindks` dragon kills (default 10).
- After any battle victory, for the defeated creature it rolls `chance`% (per creature, default 5) separately for the weapon and for the armour, if a name is set.
- On a weapon drop the player's weapon is renamed to the creature's weapon. If the configured attack is higher than the player's current weapon damage, the weapon damage (and attack) is raised to it; otherwise only the name changes ("looks cooler"). A weapon value > 0 replaces the weapon's sell value.
- Armour works the same way with defence and armour value.
- With `onlyonce` on, at most one weapon and one armour drop happen per page load (useful for multi-creature fights).

## Settings
| Setting | Description | Default |
|---|---|---|
| mindks | Minimum DKs before weapon/armour drops | 10 |
| onlyonce | Allow weapon/armour drop once per battle | 0 |

## Player preferences
None. Creature preferences (`prefs-creatures`, set per creature in the creature editor):

| Preference | Description | Default |
|---|---|---|
| weaponname | Weapon name (max 40) | (empty) |
| weaponatk | Weapon attack (0–30) | (empty) |
| weaponvalue | Weapon value | (empty) |
| armourname | Armour name (max 40) | (empty) |
| armourdef | Armour defence (0–30) | (empty) |
| armourvalue | Armour value | (empty) |
| chance | Chance for the drop, % (applied separately to weapon and armour) | 5 |

## Hooks
- `battle-victory` – rolls and applies the drops.

## Database & files
Reads `module_objprefs` directly for the creature's prefs. No tables or files of its own.

## Notes
- Bug: the code reads the armour defence from `$prefs['armordef']`, but the creature pref is named `armourdef`, so the armour defence is always 0 and armour drops never improve defence (only the name and value change).
- The drop replaces the weapon/armour name even when it is worse, without asking the player; the old item is simply gone (its stats are kept).
