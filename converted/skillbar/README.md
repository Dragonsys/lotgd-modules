# Skill Bar

`skillbar.php` · **Category:** Stat Display · **Version:** 2.0.1 · **Author:** Christian Rutsch, bug fixed by MarcTheSlayer

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Under a "Skills" heading in the character stats, shows one line for each specialty the player has uses left in:
"uses / max" and a small bar. At each new day the module records every specialty's uses as the day's maximum, and when
a specialty's uses go up during the day (a skill level-up) the maximum is raised by the same amount, so the bar stays
right. Works with any specialty module that keeps its remaining uses in a pref named `uses` and answers the
`specialtymodules`, `specialtynames` and `specialtycolor` hooks (the three bundled specialties do).

## Installing on Resurrection
1. Unzip `skillbar.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `skillbar.php` in `modules/` and this README in `docs/skillbar/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `skillbar` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'skillbar'` to `resurrection_bundled_modules()` and
   `'skillbar' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
No settings. One player preference, view only (the module keeps it; the Preferences page has no field for it):

| Preference | Meaning |
|---|---|
| `max` | An array of all available specialties (view only: the stored maximum per specialty, kept by the module) |

The module also stores a `skills` preference (the skill level per specialty at the new day), as the original did.

## Changes from the original
- Version raised from 1.1 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/skillbar/skillbar.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; removed the colour codes from the author text.
- The bar was an inline-styled `<table>` (`style=`, `bgcolor` are refused by the Content Security Policy); it is now the
  game's own bar classes (`rz-statbar-track` and `rz-statbar-fill rz-fill-N`). The number takes the colour the bar had
  (green above 60%, yellow above 25%, red below).
- The game keeps one hook row per module, hook and function and only runs a module's own `skillbar_dohook`, so 1.1.2's
  second `incrementspecialty` hook (priority 1, reading the uses before the specialty module adds its own) cannot be kept
  (the game answers it with an error page). The uses are now read when each page begins (`everyheader-loggedin`), and the one
  `incrementspecialty` hook after the specialty module stores the difference as before.
- The hook priority `INT_MAX` (4294967295) does not fit the hook table's signed column, which strict MariaDB refuses;
  the highest value that fits (2147483647) is used for the new-day and `incrementspecialty` hooks.
- A stored maximum of 0 (or below the uses) is raised to the uses, which the 1.1.2 notes list as a division by zero
  (a fatal error on PHP 8); a missing entry for a specialty is read as 0 instead of an undefined array key.
- The stored maximum is read without `@unserialize()` (a damaged value is treated as missing, with no PHP notice) and
  the new-day hook no longer reads `$skills` before it is set when no specialty module is installed.
- The uses, the maximum and the skill levels are cast to integers; the specialty name is escaped; every preference call
  names this module (a hook that ran another module's hooks first could otherwise read another module's preference).

## Limits on Resurrection
- The bar has the game's single bar colour. The `specialtymodules` hook is called by this module itself; it is not
  on the game's own list of hooks that fire, but the bundled specialties answer it.
- The uses a level-up adds are found by comparing the uses at the start of the page with those after the specialty module's own hook; a use
  spent on that same page lowers the amount the stored maximum rises by.

## Original
The unconverted module and its documentation: [`classic-lotgd/skillbar.php`](../../classic-lotgd/skillbar.php),
[`docs/modules/skillbar.md`](../../docs/modules/skillbar.md).
