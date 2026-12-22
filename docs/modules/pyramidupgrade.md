# Upgrade Pyramids

`classic-lotgd/pyramidupgrade.php` · **Category:** Clan · **Version:** 1.0 · **Author:** Kalazaar
**Requires:** clanpyramid (Clan Pyramid by Kalazaar)
**Source:** Clans__clanpyramid.zip from dragonprime-reborn.ca

## Summary
A one-time database migration for upgrading an older Clan Pyramid install, moving clan kill/point data to the separate Clan HoF module and deleting obsolete data. It has no gameplay of its own.

## Resurrection compatibility
**Not planned for conversion.** This only migrates older installs, so a fresh game has nothing for it to do.

## What it does
All work happens when the module is installed:
- Renames `module_userprefs` rows of `clanpyramid` with setting `kills` and `cp` to module `clanhof`.
- Deletes `clanpyramid` prefs `square1`, `leave`, `wall`.
- Deletes `clanpyramid` settings `doorno`, `doorso`, `dooreo`, `doorwo`, `doorni`, `doorsi`, `doorei`, `doorwi`, `doort`.

After installing it once, it can be uninstalled.

## Settings
None.

## Player preferences
None.

## Hooks
None.

## Database & files
Updates and deletes rows in `module_userprefs` and `module_settings`.

## Notes
- The migration runs on every install/reinstall; running it again is harmless once the old rows are gone.
- Deleted data cannot be recovered; back up the database first.
