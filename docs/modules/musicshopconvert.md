# Musicshop Converter

`classic-lotgd/musicshopconvert.php` · **Category:** Converter · **Version:** 5.0 · **Author:** DaveS
**Requires:** None (used with musicshop)
**Source:** musicshop.zip from dragonprime-reborn.ca

## Summary
A one-time migration tool that moves pre-5.0 Music Shop data (about 40 separate prefs per player) into the single serialized `allprefs` pref that musicshop 5.x uses.

## Resurrection compatibility
**Not planned for conversion.** A one-time migration tool for old installs; a fresh game has nothing to migrate.

## What it does
1. **Install** (while the old musicshop is still installed): for every account it reads the old individual musicshop prefs and stores them, serialized, as this module's `allprefs`. It also copies the shop settings. It then tells the admin to uninstall the old musicshop and install the new one.
2. **Grotto "Converters > Convert musicshop"** (after the new musicshop is installed): copies each account's stored `allprefs` and the settings into musicshop, and says the converter can now be uninstalled.

## Settings
Holding copies of musicshop's settings: musicshoploc, goldlevel, musicbookbio, musicbio, permhp, hof, pp (same defaults as musicshop).

## Player preferences
| Preference | Description | Default |
|---|---|---|
| allprefs | Converted musicshop data held between the two steps | (blank) |

## Hooks
- `superuser` – the convert link.

## Database & files
Reads every account. Writes module prefs and settings for musicshop.

## Notes
- Bug: the run step copies a setting named `musicshopconvertloc`, which does not exist, so the shop location is not carried over. Set `musicshoploc` again by hand after converting. `nosuper` is not copied either.
- The order matters. Uninstalling the old musicshop deletes its prefs, so the converter must be installed first. Uninstalling the converter before running step 2 loses the data.
- Both steps loop over every account, which can be slow on large servers. Only useful for upgrades from versions earlier than 5.0; not needed on new installs.
