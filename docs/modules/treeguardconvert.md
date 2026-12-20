# treeguard Converter

`classic-lotgd/treeguardconvert.php` · **Category:** Converter · **Version:** 5.0 · **Author:** DaveS
**Requires:** None (used once with the old and new `treeguard` modules)
**Source:** treeguard.zip from dragonprime-reborn.ca

## Summary
A one-time admin tool that migrates Tree Guard data from versions before 5.0 (separate prefs) to the 5.x format (one serialized `allprefs` pref). Uninstall it after use.

## Resurrection compatibility
**Not planned for conversion.** A one-time migration of pre-5.0 Tree Guard data; a Resurrection server has no such data to convert.

## What it does
- **On install**: copies each account's old `treeguard` prefs (`fgold`, `fwood`, `fturn`, `ftime`, `tguard`) into this module's `allprefs` pref, and copies the old module's settings into its own settings. Then tells the admin to uninstall the old treeguard, install the new one, and run the converter.
- **Grotto → Converters → Convert Treeguard**: copies `allprefs` into the new `treeguard` module for every account and restores the settings.
- Full steps are in `modules/treeguard/readme.txt`.

## Settings
Same names as Tree Guard, used only as temporary storage: makefence (1), fencegold (300), fencewood (4), fenceturn (3), fencetime (100), treeguard (1), guardgold (1000), guardtime (30).

## Player preferences
| Preference | Description | Default |
|---|---|---|
| allprefs | Preferences for treeguard (view only) | (empty) |

## Hooks
- `superuser` – "Convert Treeguard" link under Converters.

## Database & files
Loops over all `accounts`; reads/writes `module_userprefs` and module settings.

## Notes
- `fencetime` is never saved at install, and `fencewood` and `fencetime` are not restored by the convert step, so those two settings fall back to the new module's defaults.
- The Converters link is shown to every staff member who can open the grotto.
