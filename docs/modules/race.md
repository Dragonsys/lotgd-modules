# Race Editor

`classic-lotgd/race.php` · **Category:** Administrative · **Version:** 2005.10.27 · **Author:** Twisted
**Requires:** None (uses cities if active)
**Source:** Races__race.zip from dragonprime-reborn.ca

## Summary
A beta in-game editor for creating simple races stored in a database table, without writing a race module per race. Created races have only a home city, mine-death chance, a DK requirement and a flat +10% experience bonus. Several parts are buggy.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. Race Editor exists to create new database races; any player of one cannot get a new day. Details: Created races set accounts.race to a new name; lib/newday_daily.php:96-97 resurrection_newday_validate() throws "Invalid bundled identity" for any race other than Human/Elf/Dwarf/Troll, so those players' new days stop. (File paths are in the Resurrection v1.1.0 source.)

## What it does
- Grotto > Editors > **Race Editor** (users with `SU_EDIT_MOUNTS`): list races with Edit/Delete links, and an Add Race form.
- Each race has: base name (stored in `accounts.race`), formal name, author, "choose race" text (shown on the race selection page), "race chosen" text, home location, mine death chance (0–100) and minimum dragon kills.
- **Race selection (new day)**: every race in the table is listed with its text, in table order; the list stops at the first race whose DK requirement the player does not meet.
- **Choosing**: shows the "race chosen" text; with cities active, sets the home city (and current location for brand-new characters).
- **In play**: the formal race name appears in "Vital Info"; members get +10% experience from forest creatures; the race's death chance is used in the mines (`raceminedeath`).
- **Uninstall**: moves all players of editor races to `RACE_UNKNOWN` and players in those races' cities to the capital, then drops the table.

## Settings
None.

## Player preferences
None.

## Hooks
- `superuser`: editor link.
- `racenames`: registers the current player's race name.
- `charstats`: race name in Vital Info.
- `chooserace`: lists editor races.
- `setrace`: race-chosen text and home city.
- `newday`: home-city check (does nothing, see Notes).
- `raceminedeath`: race's mine death chance.
- `creatureencounter`: +10% creature experience.

## Database & files
Creates table `races` (basename, formalname, author, chooserace, setrace, location, deathchance, dragonkills). Code in `modules/race/` (`add.php`, `edit.php`, `delete.php`, `editor.php`, `form.php`, `select.php`, `sql.php`, `update.php`, `checkcity.php`).

## Notes
- Editor forms insert POST values into SQL unescaped; an apostrophe in a race text breaks the query (admin-only input). The run page itself has no superuser check and relies on the grotto link.
- `update.php` updates `deathchance` with `WHERE basicname=...` (typo), so death chance can never be changed after creation.
- `checkcity_dorace()` reads `$race` instead of its `$arg` parameter, so it never does anything.
- `racenames` only adds the viewing player's own race, not all editor races.
- `sql.php` uses `each()`, removed in PHP 8. The table has no primary key.
