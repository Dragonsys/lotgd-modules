# Race - Centaur

`classic-lotgd/racecentaur.php` · **Category:** Races · **Version:** 1.1 · **Author:** eph
**Requires:** racehuman (checked at install)
**Source:** Races__racecentaur.zip from dragonprime-reborn.ca

## Summary
A horse-folk race that lives in the Human village and gets extra travel between cities each day. Otherwise it has only a small PvP defense bonus.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. Adds a new playable race; a player who picks it cannot get a new day. Details: Sets accounts.race to a non-bundled race via chooserace/setrace; lib/newday_daily.php:96-97 resurrection_newday_validate() throws "Invalid bundled identity" for any race other than Human/Elf/Dwarf/Troll. (File paths are in the Resurrection v1.1.0 source.)

## What it does
- **Install:** refuses unless `racehuman` is installed.
- **Race choice:** offered when the player has **more than** `mindk` dragon kills (default 0, so at least 1 DK is needed). With `cities`, home city and location become the Human village (capital if `racehuman` is inactive).
- **Travel:** +`xtravel` extra travels per day (default 1) through the `cities` module's `count-travels` hook.
- **New day:** applies a permanent buff "Equine Speed" that has no stat effect (label only).
- **PvP:** when attacked, +2+floor(level/5) defense and 5% less hitpoints.
- **Mine:** `minedeathchance`% (80), with a save message.

## Settings
| Setting | Description | Default |
|---|---|---|
| minedeathchance | Percent chance for Centaurs to die in the mine | 80 |
| mindk | DKs needed (player must have more than this) | 0 |
| xtravel | Extra travels per day | 1 |

## Player preferences
None.

## Hooks
- `chooserace`, `setrace` — offer and home city.
- `newday` — cosmetic buff, fixes home city.
- `count-travels` — adds extra travels.
- `pvpadjust` — defense bonus when attacked.
- `raceminedeath` — mine death chance.
- `charstats`, `racenames` — race display.

## Database & files
None. Uninstall resets Centaurs to unknown race. The original download also contained an unrelated text file (`downloadmanagement.txt`) of DragonPrime download descriptions and an old site FTP login; it was left out of this repo because it holds credentials and is not used by the module.

## Notes
- The file starts with `if ($_GET['op']=="download")` that echoes its own source when requested directly as `modules/racecentaur.php?op=download`. It reveals only the module source, but it also runs (and fails with a warning) on any game page with `op=download` while the module is loaded. Safe to delete those lines.
- The DK check uses `>` instead of `>=`.
