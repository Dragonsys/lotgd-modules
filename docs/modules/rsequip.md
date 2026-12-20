# Rucksack und Equipment (german)

`classic-lotgd/rsequip.php` · **Category:** General · **Version:** 0.2 · **Author:** Antic
**Requires:** itemdat_editor 0.55
**Source:** rsequip.zip from dragonprime-reborn.ca

## Summary
German-language backpack popup for Antic's item system: lists the player's items and lets them drop or give items to other players. It has serious security holes and should not be enabled as is.

## Resurrection compatibility
**Not planned for conversion.** Only matters with the Inventory system (`inventory`), which is not converted.

## What it does
- Character stats get "Rucksack: Öffnen", a popup window.
- The popup lists active items owned by the player (`itemdat` joined with `itemclass`) with actions:
  - **ablegen** (drop): items whose class has no `ac` flag are deleted, others are set back to unowned.
  - **handeln** (trade, if the item is tradeable): a paged, searchable list of living, unlocked players with more DKs than the class's `mindk`; clicking one moves the item to them, unless their backpack is full (`inhalt` >= `groesse`).
  - **anziehen** (equip): placeholder, does nothing.
  - Item name opens an info page with its description.
- On every page hit, the player's item count is recalculated into `inhalt`.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| groesse | Backpack capacity | 20 |
| inhalt | Items in backpack (view only) | |

## Hooks
- `charstats`: popup link.
- `everyhit`: recounts items (one query per page view).
- `biotop`: registered, does nothing.

## Database & files
Uses `itemdat` and `itemclass` from itemdat_editor. Code in `modules/rsequip/` (`install.php`, `charstats.php`, `everyhit.php`, `run.php`).

## Notes
- **Security:** the module sets `override_forced_nav`, so every query-string value is attacker-controlled. `act=del&itemid=N` deletes or disowns any item without an owner check, and `op=handel&act=trade&itemid=N&acctid=M` transfers any item to any account. `itemid`, `acctid`, `iclass` and `sort` are put into SQL unquoted or unescaped, and the POSTed search name goes into a `LIKE` unescaped: SQL injection.
- Text is German only.
