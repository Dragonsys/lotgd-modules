# Elessas Waterfall

`elessasfall.php` · **Category:** Forest Specials · **Version:** 2.0.1 · **Author:** Elessa, technical assistant: Oliver Brendel

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A gender-sensitive forest special: the player finds a path to a waterfall where an elven maiden is bathing. They can
walk away, gaze, talk to her (male characters), provoke her (female characters) or run. Outcomes depend on charm and
race (Elf, Troll and Dwarf get modifiers) and range from charm and buffs to losing all gold, a gem, charm, or having
the weapon or armour destroyed.

## Installing on Resurrection
1. Unzip `elessasfall.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `elessasfall.php` in `modules/` and this README in `docs/elessasfall/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `elessasfall` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'elessasfall'` to `resurrection_bundled_modules()` and
   `'elessasfall' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`
   instead. That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Type | Description | Default |
|---|---|---|---|
| maxcharm | int | PC charm value for the best result | 100 |

No player preferences.

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/elessasfall/elessasfall.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard and dropped the closing `?>`; line endings normalised to LF.
- The Gaze "blow-kiss" HP bonus (+20% of current hitpoints) is rounded to a whole number (it was a float; 1.1.2's
  database rounded it on save, so the result is the same).
- `maxcharm` is read as an integer and treated as at least 1, so an empty or 0 setting no longer divides by zero
  (PHP 8 `DivisionByZeroError`). The Talk/Provoke score is cast to an integer.
- The Run-away trip damage from `e_rand()` is cast to an integer (it could come back as a float).
- Every loss from an unsigned account field is kept at 0 or more with `max(0, ...)`: charm (-1 and -2), the gem lost
  when provoking, attack and defence when the weapon or armour is destroyed, the permanent max hitpoint, and the forest
  fight lost after tripping. Strict MariaDB stops the page on a negative value in these columns. In 1.1.2 charm and
  turns could go below 0; here they stop at 0.
- **Behaviour fix:** the Elven Maiden buff had `"defmod">=1.2` (a comparison, not `=>`). That put a stray
  `0 => true` entry in the buff, which Resurrection's buff check (`BuffState`) refuses, so the buff would have stopped
  the page. The entry is removed, which keeps the original's effect (no defence bonus). If you want the bonus the
  author meant, change the commented line to `"defmod"=>1.2,`.
- **Behaviour fix (text only):** `if ($losthp=1)` was an assignment, so "You lose one permanent hitpoint" was always
  printed in the worst Talk outcome, even when the weapon or armour was destroyed instead. It is now `==`, with
  `$losthp` initialised to 0, so the line shows only when a max hitpoint was actually lost.
- The four charm and maiden buffs had `"minioncount"=>1` with no minion damage, which does nothing in a fight but makes
  Resurrection's training and PvP refuse to start while the buff lasts ("Training unavailable"); it is removed. The
  maiden's `regen` buff gets empty `effectmsg` and `effectnodmgmsg`, which those pages require (empty keeps the
  original's silent healing).

## Limits on Resurrection
- Race modifiers match the exact race names `Elf`, `Troll` and `Dwarf`, as in the original.
- The install step prints "Module Elessas Fall updated" when reinstalled while active, as in the original; harmless.
- The weapon/armour destruction is permanent and harsh for a random event (as in the original).

## Original
The unconverted module and its documentation: [`classic-lotgd/elessasfall.php`](../../classic-lotgd/elessasfall.php),
[`docs/modules/elessasfall.md`](../../docs/modules/elessasfall.md).
