# Doppleganger Converter

`classic-lotgd/dopplegangerconvert.php` · **Category:** Converter · **Version:** 5.0 · **Author:** DaveS
**Requires:** doppleganger 3.0
**Source:** doppleganger0.zip from dragonprime-reborn.ca

## Summary
A one-time migration tool for upgrading the Doppleganger module from a version before 5.0 to 5.x, which packs most per-player prefs into one serialized `allprefs` value. Uninstall it after use.

## Resurrection compatibility
**Not planned for conversion.** It is a one-time migration tool for old installs, and a fresh game has nothing to migrate.

## What it does
Follow the steps in `modules/doppleganger/readme.txt`:
1. Install and activate the converter while the **old** doppleganger module is still installed. Install copies every account's old doppleganger prefs (encounter, last opponent, copied name/armour/weapon/sex, three phrases and approval states) into this module's packed `allprefs` pref, and copies `dopplename`, `user_stat`, `super` and all settings.
2. Uninstall the old doppleganger, copy in and install the new version.
3. In the Grotto choose **Converters → Convert Doppleganger**: the saved prefs and settings are copied into the new doppleganger module.
4. Uninstall the converter.

## Settings
Same settings as the Doppleganger module (forest, mindk, doppledk, phrase1dk–phrase3dk, dopyom, perexpl, death, dghp, dgatt, dgdef, name, armor, weapon, sex); they only hold copied values. See `doppleganger.md`.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| super | Admin/Moderator Doppleganger phrase approval? | 0 |
| dopplename | Has the player received a Doppleganger? | 0 |
| user_stat | Receive a mail when your Doppleganger fights another player? | 1 |
| allprefs | Packed copy of the old per-player data | (empty) |

## Hooks
- `superuser` – "Convert Doppleganger" nav under "Converters".

## Database & files
Reads every account's module prefs; no tables of its own.

## Notes
- The old `encounter` pref is stored under the key `encounter`, but the new module uses `encountered`; this only affects the daily flag and resets on the next new day.
- The Grotto nav is shown to anyone who can open the Grotto and the run page has no permission check; running it again after real play would overwrite current doppleganger data with the old copy. Uninstall the converter promptly.
- If the converter is installed after the old module is gone, it copies empty values.
