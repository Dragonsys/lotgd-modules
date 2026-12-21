# Halloween XP (timelocked)

`halloween_xp.php` · **Category:** Holidays|Halloween · **Version:** 2.0.2 · **Author:** Oliver Brendel

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Gives a percentage experience bonus on forest victories during a date range, and a "Happy Halloween" buff as a
reminder. Between `partystart` 00:00 and `partyend` 00:00 of the current year, each won forest fight pays `xpmod`%
(default 10%) of the fight's experience plus 1 as a bonus and prints it, and each new day applies a cosmetic buff with
no effect.

## Installing on Resurrection
1. Unzip `halloween_xp.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `halloween_xp.php` in `modules/` and this README in `docs/halloween_xp/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `halloween_xp` 2.0.2 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'halloween_xp'` to `resurrection_bundled_modules()` and
   `'halloween_xp' => '2.0.2'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| xpmod | Percentage of the xp bonus (0-100, step 5) | 10 |
| partystart | Start Date MM-DD | 10-29 |
| partyend | End Date MM-DD | 11-02 |
| buffname | What is the buff name? (internal key) | Happy Halloween |
| buffcolor | What is the buff name with color? | `` `$H`)appy `$H`)appy Halloween `` |
| buffwearoff | Text for the wearoff message of the buff. | Halloween is over! |

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/halloween_xp/halloween_xp.zip>). Nothing else changed from the tested 2.0.
- Version 2.0.2 removes a duplicated `case "newday":` label in the hook (a SonarQube finding). Behavior is unchanged. Nothing else changed from 2.0.1.
- Added the entry guard.
- **The bonus moved to another hook.** Resurrection never fires `forest-victory-xp` (it is not in the guide's list), so
  the bonus could never be paid. The module now hooks `battle-victory` and pays the bonus there on a won forest fight
  (`type` `forest`), once per fight: the base is the experience the forest pays, the average of the foes' experience
  as `forestvictory()` counts it, and the bonus `round(base × xpmod / 100) + 1` is added to the player's experience
  with the same "Happy Happy Halloween! Base: ..., XP Bonus: ... points!" line.
- `xpmod` is cast to a number, the date settings and buff texts to text; the buff is skipped if `buffname` is empty
  (an empty buff name would stop the new day).

## Limits on Resurrection
- The bonus line now prints before the forest's "You have slain ...!" lines (the hook runs before `forestvictory()`),
  and its base leaves out the forest's level-difference and multi-foe bonuses, which the original's hook may have
  included. With one foe of the player's level it is the same amount.
- Date ranges across New Year do not work (as in the original); the end day itself is excluded.
- The buff's translation schema is `modules-donation`, as in the original.
- Test in a live game: set `partystart`/`partyend` around today, win a forest fight: the bonus line shows and the
  experience goes up by base + bonus. Start a new day: the "Happy Happy Halloween" buff is listed.

## Original
The unconverted module and its documentation: [`classic-lotgd/halloween_xp.php`](../../classic-lotgd/halloween_xp.php),
[`docs/modules/halloween_xp.md`](../../docs/modules/halloween_xp.md).
