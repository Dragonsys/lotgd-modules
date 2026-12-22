# Lost Ruins Converter

`classic-lotgd/lostruinsconvert.php` · **Category:** Converter · **Version:** 5.0 · **Author:** DaveS
**Requires:** lostruins 3.0
**Source:** lostruins.zip from dragonprime-reborn.ca

## Summary
A one-time migration tool for upgrading the Lost Ruins module from a pre-5.0 version (separate prefs) to 5.x (a single serialized `allprefs` pref). Only needed on servers that ran an old Lost Ruins; uninstall it afterwards.

## Resurrection compatibility
**Not planned for conversion.** This is a one-time upgrade tool for old Lost Ruins installs, which a fresh game doesn't have.

## What it does
- **On install:** for every account it reads the old `lostruins` prefs `firstruin`, `usedexpts` and `sexcount` and stores them as a serialized array in its own `allprefs` pref, and copies most `lostruins` settings into its own settings. It then prints instructions to uninstall the old module, install the new one, and run the conversion.
- **Grotto:** adds "Convert Lost Ruins" under a "Converters" heading on the superuser page. Running it copies each account's stored `allprefs` and the saved settings back into the new `lostruins` module, then says the converter can be uninstalled.
- The full procedure is in `modules/lostruins/readme.txt` (its step 3, "view any user's preferences", is no longer needed since install does the copy).

## Settings
| Setting | Description | Default |
|---|---|---|
| exploreturns, runonce, poisoned, sexchange, case3g … case25ge, quarrytrig, quarrycount, quarryfound, qgold, qgems, ruin1–3 trig/count/found | Holding copies of the matching `lostruins` settings (see that module's doc) | Same as lostruins, except `sexchange` 5 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| allprefs | Holding copy of the player's converted Lost Ruins data | empty |

## Hooks
- `superuser` – adds the "Convert Lost Ruins" link.

## Database & files
No tables. Reads every row of `accounts` (once on install, once on conversion) and reads/writes module prefs and settings of `lostruins`.

## Notes
- Order matters: install the converter while the old lostruins is still installed (its prefs are deleted on uninstall), then swap modules, then run the conversion.
- `case11g`, `case2`, `limitloc` and `ruinsloc` are not copied; review them after converting.
- The run page has no superuser check of its own; it relies on the link only being offered on the superuser page.
- Uninstall removes nothing beyond the module's own prefs/settings.
