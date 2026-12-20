# Gold Fever

`rbuffdwarf.php` · **Category:** Racial Buff · **Version:** 2.0.1 · **Author:** Jason Tomlinson

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A racial bonus, meant for dwarves, that raises the maximum hit points with the gold the player carries: one hit point for every
set amount of gold (100 by default). Carrying less gold lowers the maximum again, and a display-only buff shows the current bonus.
A dwarf whose hit points reach 0 because the gold went away dies of "gold fever": the gold is lost, a percentage of the experience
is lost, and the Shades page says why. The race is a setting.

## Installing on Resurrection
1. Unzip `rbuffdwarf.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `rbuffdwarf.php` in `modules/` and this README in `docs/rbuffdwarf/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `rbuffdwarf` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'rbuffdwarf'` to `resurrection_bundled_modules()` and
   `'rbuffdwarf' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| goldperhp | Gold carried for each maximum hit point gained (1 to 1000000) | 100 |
| feverloss | Percent of experience lost to gold fever (0 to 100) | 15 |
| availablerace | The race the bonus is for (up to 25 characters, as the race is named in the game) | Dwarf |
| maxbonus | The most hit points the gold can give, 0 for no limit (new) | 0 |

| Preference | Description | Default |
|---|---|---|
| hpgained | Hit points the module has added to the player's maximum | 0 |
| goldfeverdeath | Died of gold fever, until the Shades page has said so | 0 |

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/rbuffdwarf/rbuffdwarf.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard, bound SQL values, and a setting range for each number.
- The bonus is worked out again from the gold on every page that fires one of the hooks, and only the difference from the stored
  bonus is applied to the maximum and the current hit points, so reloading a page changes nothing. A player who stops being the set race
  loses the bonus (and the buff) at the next page.
- The bonus is taken out of the maximum hit points at a dragon kill through the game's `hprecalc` hook, as the game's own modules do.
  The original kept it in the maximum, so a dragon kill carried part of it into the next life and the bonus was added a second time.
- The maximum never drops below 1; the current hit points are cut with it.
- Gold fever: a dwarf at 0 hit points or less is set to dead with 0 hit points, loses the gold and the set percent of experience,
  a line goes to the debug log, and the player is sent to the Shades. The Shades text names the set percent (the original printed a variable it never set).
- Withdrawing gold from the bank, then depositing it, raises and lowers the maximum with it. Nothing builds up from this, but a hurt dwarf who deposits can die of the fever,
  which is the module's design. The new `maxbonus` setting caps what gold can give; it is off by default.
- The uninstall hands the stored bonus back to everybody who has it (dead players keep 0 hit points, nobody drops below 1).
- Removed the `villagetext` hook (the game fires it before the page header, so a message would be lost).

## Limits on Resurrection
- The `lumberyard`, `lostruins`, `quarry` and `travel` hooks belong to modules Resurrection does not have, so they never fire. The bonus is
  recalculated on the village and forest pages (and the dragon kill, and the Shades); a dwarf who spends all the gold elsewhere
  is checked at the next village or forest page.
- The player must have the race named in `availablerace`. The bundled Dwarf race is named `Dwarf`.

## Original
The unconverted module and its documentation: [`classic-lotgd/rbuffdwarf.php`](../../classic-lotgd/rbuffdwarf.php),
[`docs/modules/rbuffdwarf.md`](../../docs/modules/rbuffdwarf.md).
