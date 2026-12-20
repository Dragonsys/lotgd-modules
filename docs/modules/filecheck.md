# File Check

`classic-lotgd/filecheck.php` · **Category:** Administrative · **Version:** 1.0.6 · **Author:** Torne
**Requires:** None
**Source:** filecheck.zip from dragonprime-reborn.ca

## Summary
Admin tool that MD5-checksums the core LotGD files (and core modules) and lists which ones are missing or changed from the original release. It only has checksums for versions 1.0.0 to 1.0.6, so on a DragonPrime Edition 1.1.x server it just reports that the version is not supported.

## Resurrection compatibility
**Not planned for conversion.** Does nothing on this game: it only has checksums for LotGD 1.0.0–1.0.6.

## What it does
- Megausers (SU_MEGAUSER) get "File Check" under Actions in the Grotto.
- The page shows an explanation and a "Check files" nav. Checking compares each known file with `md5_file()` and lists "X is missing" or "X has been changed", then "Done."
- The checksum sets are matched against the global `$logd_version`. Sets are stored newest first (1.0.6, 1.0.5, 1.0.4, 1.0.3, 1.0.2, 1.0.1, 1.0.0) and merged down to the running version, so older versions reuse unchanged entries from newer lists. Entries with an empty checksum are skipped.
- If the version is not in the list, it says checksums are not available.

## Settings
None.

## Player preferences
None.

## Hooks
- `superuser`: adds the Grotto link for megausers.

## Database & files
No tables. Reads core files relative to the game root.

## Notes
- No checksums for 1.1.x, so the module is of no practical use on this codebase.
- The run function checks `SU_MEGAUSER` itself, so it is safe even if the link were reached directly.
