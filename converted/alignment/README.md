# Alignment Core

`alignment.php` · **Category:** Stat Display · **Version:** 2.0.1 · **Author:** Chris Vorndran (original script by WebPixie)

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Gives every player a numeric Good/Neutral/Evil alignment that other modules and certain kills raise or lower. It is
shown in the stat bar (with the number, if `display-num` is on) and as a word in the bio. PvP kills and creatures with
an `al` value change it, and a mount with an `al` value changes it each new day. Many other modules use its API in
`modules/alignment/func.php`: `align()`, `get_align()` and `set_align()`.

## Installing on Resurrection
1. Unzip `alignment.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `alignment.php` in `modules/`, the `alignment/` folder in `modules/` and this README in `docs/alignment/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `alignment` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'alignment'` to `resurrection_bundled_modules()` and
   `'alignment' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| evilalign | At or below this is Evil | 33 |
| goodalign | At or above this is Good | 66 |
| display-num | Show the number next to the word | Yes |
| reset | Clamp alignment to max/min at new day | No |
| max-num | Maximum alignment | 100 |
| min-num | Minimum alignment | 0 (was -100) |
| shead | Stat heading it appears under | Vital Info |
| pvp | PvP affects alignment | Yes |

| Player preference | Description | Default |
|---|---|---|
| alignment | Current alignment number (`int`) | 50 (was the text "none") |

| Mount / creature preference | Description | Default |
|---|---|---|
| al (mounts) | Alignment change from owning this mount, each new day | 0 |
| al (creatures) | Alignment change for slaying this creature | 0 |

## Changes from the original
- Version raised from 1.82 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/alignment/alignment.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard to both PHP files and removed their closing `?>`.
- **The alignment is a number.** The pref defaulted to the text "none". On PHP 8 `increment_module_pref()` does
  `+= (float)$value` on the cached value, so the first change to a player stored as "none" threw
  `TypeError: Unsupported operand types: string + float`, and `"none" > "66"` is true on PHP 8, so a new player
  counted as Good in the PvP check. The pref is now `int` with default 50.
- **New defaults on a 0..100 scale.** The thresholds (33/66) suit 0..100, but min/max were -100/100 and the old
  "none" reset gave 0, which is Evil. `min-num` is now 0 and `max-num` stays 100, and every player starts at 50
  (Neutral). A new note row under Maximum/Minimum says so. Existing installs keep their stored settings.
- **"none" counts as the midpoint.** `get_align()` returns an integer, and the midpoint of `min-num` and `max-num`
  (50 with the defaults) for a value that is not a number. Every comparison and calculation in the module casts to
  integers.
- **Old "none" rows are repaired at the new day.** The `newday` hook stores the midpoint for a player whose stored
  value is not a number, and stores the current value (50) for a player who has no row yet. That is at most one write
  per player, and only when needed; a player who already has a number is never written to. The stored row matters
  because `increment_module_pref()`, which `align()` and several other modules (for example `ladyorgent`) use, stores
  the change alone when there is no row, so a new player would otherwise jump from 50 to 1. The old repair inside the
  `reset` branch (`if ($align == "none")`) is replaced by this one, which runs whether `reset` is on or not.
- `align()` also stores a number first when needed (same helper, `alignment_ensure_stored()` in `func.php`), so a
  change on the same day the module is installed works. `set_align()` stores an integer. The `align-val-adjust`
  modifier is read as a number. `align()`, `get_align()` and `set_align()` keep their names and arguments; two
  helpers are added: `alignment_midpoint()` and `alignment_ensure_stored()`.
- The `charstats` hook only reads (no write on any page load); a value that is not a number shows as the midpoint until
  the next new day stores it. Its text variable is now always set (it was undefined if the thresholds were set so
  that no branch matched).
- `battle-victory`: reads `$options['type'] ?? ''`, `$badguy['creatureid'] ?? 0` and `$badguy['acctid'] ?? 0` (the
  globals `battle.php` sets; PvP sets type `pvp`). The PvP victim's alignment is read with `get_align($acctid)` as an
  integer. Level-based changes are whole numbers (`(int)round()`), passed as integers instead of `"-$new"` strings.
- `biostat`: `$args['acctid'] ?? 0`; nothing is shown for a missing account id.
- The mount and creature `al` object prefs are read with the module named (`"alignment"`), since inside a hook the
  most recent module may be another.
- Removed the leftover `debug($options)` / `debug($badguy)` calls that dumped the fight for staff after every forest
  win.
- The typo `"vertxtloc">"http://dragonprime.net/users/Sichae/"` was a comparison inside the array; it is now the array
  entry `"vertxtloc"=>...`.
- Removed the HTML (`<br/>`) from the author.
- The original's documentation mentions a duplicate `modules/alignment/alignment/func.php`. This repository's copy has
  no such file, and nothing in `modules/` or `converted/` references that path, so there is nothing to convert.

## Limits on Resurrection
- The `travel` fight type belongs to the Cities module, which Resurrection does not have; that half of the
  `battle-victory` check is kept and never fires.
- No `requires` entry, and none should be added: the module hooks `charstats`, and on Resurrection 1.1.0 a module
  with requirements loaded on the dragon point page stops the new day after a dragon kill.
- `align-val-adjust` is this module's own hook; it fires whenever `align()` is called, for any module that registers it.
- The new defaults apply to new installs. A game that already has the module stored keeps its own `min-num`/`max-num`;
  set them to 0/100 by hand if they are still -100/100.
- If `min-num`/`max-num` are changed, a player without a row still reads the pref default 50 until the next new day,
  while a stored "none" reads as the new midpoint.
- Other modules that call `increment_module_pref("alignment", ...)` directly (not `align()`) on a player with no row
  yet, before that player's first new day after install, still store the change alone (as in 1.1.2).

## Original
The unconverted module and its documentation: [`classic-lotgd/alignment.php`](../../classic-lotgd/alignment.php),
[`classic-lotgd/alignment/`](../../classic-lotgd/alignment/), [`docs/modules/alignment.md`](../../docs/modules/alignment.md).
