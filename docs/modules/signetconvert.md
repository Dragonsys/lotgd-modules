# Signet Converter

`classic-lotgd/signetconvert.php` · **Category:** Converter · **Version:** 5.22 · **Author:** DaveS
**Requires:** signetsale, signetd1, signetd2, signetd3, signetd4, signetd5 (all 3.0, by DaveS)
**Source:** signetseries.zip from dragonprime-reborn.ca

## Summary
A one-time migration tool for servers upgrading the Signet Series dungeons from a pre-5.0 release. It copies the old per-player prefs (327 separate prefs) into the 5.0 "allprefs" serialized format (19 prefs) and carries over module settings. Not needed on a fresh install; uninstall it after use.

## Resurrection compatibility
**Not planned for conversion.** A one-time migration tool for old installs; a fresh game has nothing to migrate.

## What it does
- **On install** (while the OLD signet modules are still installed): for every account, reads the old individual prefs of signetsale and signetd1-d5 and stores them, packed into serialized arrays, in this module's own prefs (`allprefssale`, `allprefsd1`..`d5`, `mazedN`, `pqtempdN`, `frhofnum`). It also copies every old module setting into its own settings.
- Admin then uninstalls the old modules, installs the 5.x ones, and uses **Converters > Convert Signet Series** in the grotto. That writes the stored data into the new modules' `allprefs`, `maze`, `pqtemp` and `frhofnum` prefs for every account and copies the settings over.
- The full step-by-step procedure is in `modules/signetconvert/README.txt` (it must be followed in order).

## Settings
Mirrors all settings of signetsale and signetd1-d5 (prices, DK requirements, dungeon locations, random-encounter rates, rewards, titles, Hall of Fame options). They are only a holding area during conversion; see the individual module docs for meanings.

## Player preferences
Holding prefs only (view-only): `allprefssale`, `super`, `allprefsd1`-`allprefsd5`, `mazed1`-`mazed5`, `pqtempd1`-`pqtempd5`, `frhofnum`.

## Hooks
- `superuser`: "Convert Signet Series" link (shown to anyone who can see the grotto; no flag check).

## Database & files
Reads `accounts`; reads and writes `module_userprefs`/`module_settings` through the pref API (one query per account per pref, slow on large servers). The `modules/signetconvert/` folder holds the series archive's README; the series' hook files and images are in `modules/signet/dohooksignetsale/` and `modules/signetimg/`.

## Notes
- **Bug:** the convert step copies `maze`, `pqtemp` and `frhofnum` using `get_module_pref("mazed1")` etc. without the account id, so every player receives the running admin's own maze/temp values and Hall of Fame number instead of their own. Dungeon maps in progress and HoF ranks are therefore not preserved correctly.
- The install hook runs the full data copy at install time; running install twice re-reads from the old modules (empty if they are already gone).
