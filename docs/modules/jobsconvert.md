# Jobs Converter

`classic-lotgd/jobsconvert.php` · **Category:** Converter · **Version:** 5.0 · **Author:** DaveS
**Requires:** None
**Source:** jobsplus0.zip from dragonprime-reborn.ca

## Summary
A one-time migration tool for upgrading the old Jobs module (before 5.0) to DaveS's "Jobs Plus" 5.0, which stores player data in a single serialized `allprefs` pref. Not needed unless you are doing that upgrade; uninstall it afterwards.

## Resurrection compatibility
**Not planned for conversion.** It only migrates data from the old Jobs module, and a fresh game has none to migrate.

## What it does
Upgrade procedure (from `modules/jobsconvert/readme.txt`):
1. With the old `jobs` module still installed, install and activate the converter. On install it copies, for every account, the old jobs prefs `reason`, `job` (capped at 5), `jobexp`, `jobapp`, `jobworked` into a serialized `allprefs` pref, plus `super` and `email`. It also copies all location, shift-pool and market-stock settings.
2. Uninstall the old jobs module and remove its files, then copy in and install the new Jobs Plus files.
3. In the Grotto, choose **Converters → Convert Jobs**. This copies the saved prefs and settings into the new `jobs` module.
4. Uninstall the converter.

The readme also says Jobs Plus needs the Furniture module (and therefore Dwellings). Jobs Plus itself is not in this archive; the `jobs.php` in this repo is the older 20050530b version.

## Settings
Holding copies of the jobs settings: `farmloc`, `millloc`, `textileloc`, `breweryloc`, `foundryloc`, `woodloc`, `jobserviceloc`, `marketloc` (locations, default the game's village), shift pools `farm`, `mill`, `textile`, `brewery`, `foundry` and stock counts `milk`, `egg`, `pork`, `beef`, `chicken`, `bread`, `cloth`, `leather`, `ale`, `breastplate`, `longsword`, `chainmail`, `duallongsword`, `fullarmor`, `duallongsworddaggers` (all default 0).

## Player preferences
| Preference | Description | Default |
|---|---|---|
| super | Allow player to process job applications if superuser | 0 |
| email | Receive mail when a job application is pending | 0 |
| allprefs | Serialized preferences for jobs | (empty) |

## Hooks
- `superuser` – "Convert Jobs" nav under Converters.

## Database & files
Loops over all rows of `accounts` on install and on conversion; data moved through module prefs/settings. `modules/jobsconvert/readme.txt` holds the upgrade instructions.

## Notes
- The old jobs module actually stores egg stock under `eggs`, while the converter copies `egg`, so egg stock is lost.
- `woodloc` is never filled from the old module (there was no wood shop), so it keeps the default village.
- The `lastworked` date is not migrated.
- Both steps run per-account pref reads/writes for every account, which can be slow on large servers.
