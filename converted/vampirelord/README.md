# Vampire Lord

`vampirelord.php` · **Category:** Forest Specials · **Version:** 2.0.1 · **Author:** genmac

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A forest event: the player finds a grim path and may follow it to a vampire lord's castle, once per character. There
they can beg for strength (+ level / 2 + 1 attack), vitality (+ level / 2 + 1 defense) or wealth (+ level x level x
100 gold); whichever they choose, the vampire bites them and they permanently lose level x 1.5 maximum hitpoints.
Afterwards the path only "seems sickeningly familiar".

## Installing on Resurrection
1. Unzip `vampirelord.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `vampirelord.php` in `modules/` and this README in `docs/vampirelord/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `vampirelord` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'vampirelord'` to `resurrection_bundled_modules()` and
   `'vampirelord' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`
   instead. That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
None. The module keeps an undeclared preference, `visited` ("yes" after the first visit), which is never reset.

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/vampirelord/vampirelord.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard.
- Removed the closing `?>` at the end of the file.
- **Bug fix:** `vampirelord_install()` was declared twice, so PHP refused to load the file at all. The second one is
  now `vampirelord_uninstall()`, as intended. Added an empty `vampirelord_dohook()`.
- **Bug fix that changes play:** begging for vitality added to `$session['user']['defence']`, which is not an account
  field, so it did nothing. It now adds to `defense`, so the vitality choice really raises defense.
- The attack/defense reward (level / 2 + 1, half a point on odd levels) is rounded to a whole number before it is
  added, so no float reaches the integer columns. MySQL rounded the stored total the same way, so the stat gained is
  unchanged; the message now shows the whole number (3 instead of 2.5).
- The maximum hitpoints loss is applied as `max(0, round(maxhitpoints - level x 1.5))`: the same rounding MySQL did
  when it stored the float, and never below 0 (the column is unsigned and strict MariaDB would refuse a negative).
- `$what_str` and `$reward` start empty/0, so an unexpected `what` value no longer reads undefined variables.

## Limits on Resurrection
None known. As in the original, the maximum hitpoints loss has no lower bound other than 0.

## Original
The unconverted module and its documentation: [`classic-lotgd/vampirelord.php`](../../classic-lotgd/vampirelord.php),
[`docs/modules/vampirelord.md`](../../docs/modules/vampirelord.md).
