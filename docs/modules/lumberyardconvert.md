# Lumberyard Converter

`classic-lotgd/lumberyardconvert.php` · **Category:** Converter · **Version:** 5.01 · **Author:** DaveS
**Requires:** lumberyard 3.0
**Source:** lumberyard.zip from dragonprime-reborn.ca

## Summary
A one-time migration tool for upgrading the Lumber Yard from a pre-5.0 version (separate prefs) to 5.x (a single serialized `allprefs` pref). Only needed on servers that ran an old Lumber Yard; uninstall it afterwards.

## Resurrection compatibility
**Not planned for conversion.** A fresh game starts without the old Lumber Yard data that this one-time migration tool exists to move.

## What it does
- **On install:** for every account it reads the old `lumberyard` prefs `firstl`, `usedlts`, `phase`, `squares`, `squareshof`, `ccspiel`, `fruitname` and `fruitid` into its own serialized `allprefs` pref, and copies the old module's settings into its own. It then prints instructions to uninstall the old module, install the new one, and run the conversion.
- **Grotto:** adds "Convert Lumberyard" under "Converters" on the superuser page. Running it copies each account's `allprefs` and the saved settings into the new `lumberyard`, then says the converter can be uninstalled.
- Full steps are in `modules/lumberyard/readme.txt` (step 3, viewing a user's prefs, is not needed since install does the copy).

## Settings
| Setting | Description | Default |
|---|---|---|
| runonce, fullsize, remainsize, plantneed, alignevil, daygrowth, clearcutter, clearcut, cccount, cutpercent, cutdown, lumberturns, chopop, fruitalign, alloworchard, squarepaymin, squarepaymax, squarepay, leveladj, beargem, crushgold, crushgem, gnomegold, fingergem, usehof, perpage | Holding copies of the matching `lumberyard` settings (see that module's doc) | Same as lumberyard, except `cccount` 6, `leveladj` 0 |
| lcharstats | Old setting for where squares show in char stats (no longer used by 5.x) | 0 |
| chopchance | Old placeholder setting (no longer used) | none |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| allprefs | Holding copy of the player's converted Lumber Yard data | empty |

## Hooks
- `superuser` – adds the "Convert Lumberyard" link.

## Database & files
No tables. Reads every row of `accounts` on install and on conversion, and reads/writes `lumberyard` module prefs and settings.

## Notes
- Install the converter while the old lumberyard is still installed (uninstalling deletes its prefs), then swap modules, then run the conversion.
- `perpage` is read from the old setting `pp`. Newer settings (`limitloc`, `lumberloc`, `levelreq`, `maximumsell`, `nosuper`, `usehofp`) are not handled; it also writes the obsolete `lcharstats` and `chopchance` into the new module. Review settings afterwards.
- The run page has no superuser check of its own; it relies on the link only being shown on the superuser page.
