# MarriageConvert

`classic-lotgd/marriageconvert.php` · **Category:** Marriage · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** marriage 1.0 (the "overhauled by Oliver Brendel" version)
**Source:** marriage0.zip from dragonprime-reborn.ca

## Summary
A one-time admin tool for upgrading from CortalUX's marriage 3.0 to Oliver Brendel's overhauled marriage: it converts every player's old flirt points into the new storage format. Install it, run it once, then uninstall it.

## Resurrection compatibility
**Not planned for conversion.** A one-time migration tool for old installs; a fresh game has nothing to migrate.

## What it does
- Adds "Convert old Flirtpoints" under Editors in the superuser grotto.
- The page warns that there is no further confirmation and shows whether old data will be kept, then offers "Commence the Conversion".
- Conversion loops over every account, reads the old `flirtsrec` pref (`sender|points,` list) of module `marriage`, and adds each entry to the new serialized prefs `flirtssent` (on the sender) and `flirtsreceived` (on the receiver). If `keep` is off, the old `flirtssen` and `flirtsrec` prefs are blanked.

## Settings
| Setting | Description | Default |
|---|---|---|
| keep | Keep the old prefs (allows switching back) | 1 |

## Player preferences
None.

## Hooks
- `superuser` – adds the "Convert old Flirtpoints" nav.

## Database & files
No tables; reads `accounts` and reads/writes `module_userprefs` rows of module `marriage`.

## Notes
- **No access check:** the run page never tests `$session['user']['superuser']`, and the module sets `override_forced_nav`, so any logged-in player can open `runmodule.php?module=marriageconvert&op=commence` and run the conversion over the whole account table.
- Conversion adds points rather than setting them, so running it twice doubles everyone's new flirt points.
- Declares a global `marriage_modifyflirtpoints()`, which the overhauled marriage's `marriage_func.php` also declares; loading both in one request is a fatal "cannot redeclare" error.
- Short open tags (`<?`).
