# Race Weapon/Armour Names

`classic-lotgd/race_weaponarmour.php` · **Category:** Races · **Version:** 1.0.0 · **Author:** MarcTheSlayer
**Requires:** race_creator 1.0.0
**Source:** Races__race_creator_v1.0.0beta.zip from dragonprime-reborn.ca

## Summary
A race_creator add-on that renames the 15 weapon and 15 armour levels and can make them cheaper for each created race, but only in that race's home village. It can also limit the weapon and armour shops to the race's home village.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. Add-on that only works for race_creator races, which cannot be used. Details: Requires race_creator, whose created races fail lib/newday_daily.php:96-97 resurrection_newday_validate() throws "Invalid bundled identity" for any race other than Human/Elf/Dwarf/Troll; the add-on has no purpose without them. (File paths are in the Resurrection v1.1.0 source.)

## What it does
- On `modify-weapon` and `modify-armor` (run once for each item row in the shops), it checks whether the player is in their race's `racevillage`. If so, it loads the race's prefs once per request, takes the discount percentage off `value`, and replaces the item name for that damage level when a name is set.
- On `village`, if the player is outside their race's home village and the race has the shop restriction on, it blocks `weapons.php` and/or `armor.php`. Inside the home village, it unblocks both shops, which also cancels any block another module placed on them.

## Settings
None. Per-race prefs in the race editor:

| Setting | Description | Default |
|---|---|---|
| weapon1-weapon15 | Weapon name for each damage level | blank (keep the stock name) |
| armor1-armor15 | Armour name for each defence level | blank |
| weaponcost | Percentage off weapon prices (0-50) | 0 |
| armourcost | Percentage off armour prices (0-50) | 0 |
| weaponshop | Weapon shop only in the race's home city | no |
| armorshop | Armour shop only in the race's home city | no |

## Player preferences
None.

## Hooks
- `modify-weapon`, `modify-armor`: rename items and apply the discount
- `village`: block or unblock the shops
- `raceinvalidatecache`: clear the cache

## Database & files
- No tables of its own. It reads `races` and `module_objprefs`.
- It caches results for 24 hours under `race_weaponarmournames-<raceid>`.

## Notes
- **The discount never works:** the code looks up `weaponcost` and `armorcost`, but the prefs are named `weaponcost` (only matched by the weapon query) and `armourcost` (never matched by `LIKE 'armor%'`). The weapon discount works only when the cache holds the weapon rows (see below), and the armour discount never works.
- **Cache key bug:** the weapon query (`LIKE 'weapon%'`) and the armour query (`LIKE 'armor%'`) share one cache key. Whichever shop is visited first decides which names are cached for 24 hours, so the other shop shows stock names.
- Unknown keys are read without `isset`, which gives notices on PHP 8 but no errors.
