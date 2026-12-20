# Varied Villages

`classic-lotgd/variedvillage.php` · **Category:** Administrative · **Version:** 1.0 · **Author:** Kara Abbott, modified code from holiday_xmas by Eric Stevens
**Requires:** None
**Source:** variedvillage.zip from dragonprime-reborn.ca

## Summary
Intended to change the world's names and monsters as players gain dragon kills: two DK tiers, each with its own forest name and description and its own pool of creatures. Only the forest description and creature swapping actually run, and the default (blank) settings make every creature an "Avenging Angel".

## Resurrection compatibility
**Not started.** Would need a complete rewrite: it is mostly broken.

## What it does
- Players with at least `dk` dragon kills (first tier) or at least `dk2` (second tier):
  - **Forest description**: the forest page gets the tier's forest name as title and `fordesc1`/`fordesc2` as text.
  - **Creatures**: every creature encounter is renamed to a random creature of the same level that admins have flagged `city1creature`/`city2creature`, with its weapon. HP, attack and defence are multiplied by (0.1 + `expbonus`). If no flagged creature exists at that level, the creature is renamed "Avenging Angel" with "Flames of Light".
- A text-munging function would replace "Forest", "Dragon", "Bank", "Inn", "Garden" and "Village" with the tier names, but it is only called from a `holiday` hook that is never registered, so the city, dragon, bank, inn and garden name settings do nothing.
- Install adds three rows to the `translations` table replacing the forest search texts with `c1desc` (under the schema `module-variedvillages`, which nothing uses).

## Settings
| Setting | Description | Default |
|---|---|---|
| dk | First DK level | (empty) |
| dk2 | Second DK level | (empty) |
| city1, city2 | City names | (empty) |
| c1desc | Forest search text | You head into the newest area looking for something to satisfy your bloodlust |
| fordesc1, fordesc2 | Forest descriptions | (empty) |
| forest1, forest2 | Forest area names | (empty) |
| dragon1, dragon2 | Dragon names | (empty) |
| bank1, bank2 | Bank names | (empty) |
| inncover, inncover2 | What the inn is covered with | (empty) |
| inn1, inn2 | Inn names | (empty) |
| garden1, garden2 | Garden names | (empty) |

## Player preferences
None. Per creature (`prefs-creatures`): `city1creature` and `city2creature` (may appear in the first/second village, default 0).

## Hooks
- `creatureencounter`: swaps creature name/weapon and scales stats.
- `forest-desc`: tier forest title and description.
- `village`: registered but not handled.

## Database & files
Inserts rows into the core `translations` table on install.

## Notes
- With `dk` and `dk2` left blank (the defaults), every player counts as second tier, so after activation every forest creature becomes "Avenging Angel" unless creatures are flagged.
- `expbonus` is not a setting, so creature HP, attack and defence are cut to 10% whenever a flagged creature is used. This makes fights trivially easy.
- `inn2` is declared without a comma before the type (`"Second Inn name?text|"`), and the munge code reads `inncover1`, which does not exist.
- The install checks `is_module_installed('variedvillages')` (wrong name), so reinstalling adds duplicate translation rows.
- The creature swap applies everywhere, not only in particular villages.
