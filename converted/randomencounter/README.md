# Random Encounter

`randomencounter.php` · **Category:** Forest Specials · **Version:** 1.0.1 · **Author:** Chris Vorndran, modified by MarcTheSlayer

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A forest event and a variant of Random Doppleganger (`randop`): the player pokes a bush and startles a player who is
sleeping in the fields (offline, in the same location). In the scuffle the two swap weapons for real: name, damage
and value, with both players' attack adjusted. The sleeper gets a "Witness Report!" mail and a news line is posted.
If no sleeper is found, "Simple Simon" springs out instead and the player takes his Rusty Wood-Chopping Axe (damage
12, value 6840). Wussing out gives 1 experience point.

## Installing on Resurrection
1. Unzip `randomencounter.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `randomencounter.php` in `modules/` and this README in `docs/randomencounter/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `randomencounter` 1.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'randomencounter'` to `resurrection_bundled_modules()` and
   `'randomencounter' => '1.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
Added in the conversion (the original had none); the default keeps the original's behaviour.

| Setting | Description | Type | Default |
|---|---|---|---|
| levelrange | Only swap with sleeping players within this many levels of the player (0 for any level) | int | 0 |

## Changes from the original
- Version raised from 0.0.1 to 1.0.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 1.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/randomencounter/randomencounter.zip>). Nothing else changed from the tested 1.0.0.
- Added the entry guard; dropped the closing `?>` at the end of the file.
- **SQL injection fixed.** The sleeper query put the player's location into the SQL text, and the update put the
  player's weapon name, value and damage and the sleeper's id into it, unescaped: a weapon name with an apostrophe
  (possible from custom-weapon modules) broke the query or could inject SQL. Every value is now a bound parameter.
- **The sleeper's update** is done in one statement: their attack loses their old weapon's damage and gains the
  player's, computed in SQL and never below 0 (`attack` is unsigned). It only changes the row if the sleeper is still
  offline and still holds the weapon just read; otherwise (they logged in or changed weapons in between) nobody is
  robbed and Simple Simon appears instead. The mail is sent only after the swap succeeded. The query also excludes
  the player's own account explicitly (the original relied on the player being logged in).
- A sleeper who holds the same weapon as the player (same name, damage and value, common with shop weapons) is still
  the one met, with the mail, as in the original: the update changes no row then, which the live test showed was read
  as a stale row and gave Simple Simon's axe instead.
- The player's attack is recomputed the same way (old weapon damage off, new on), never below 0.
- **Balance (described, setting added).** As the doc's Notes say, a low-level player can take a much better weapon
  from a high-level offline player (or the damage-12 axe early on), and the victim loses it without any action of
  their own, with only a mail to explain it. That is the module's point, and it does not break the game, so it is
  kept by default. A new setting, `levelrange`, lets a server only pick sleepers within that many levels of the
  player; with nobody in range, Simple Simon's axe is the fallback as in the original. The default, 0, keeps the
  original's "any level".
- The row's values are cast to text/integers before use.

## Limits on Resurrection
- Live test: the other-player query (offline players in the same `location`), the sleeper's update and system mail,
  and both players' attack after the swap.
- As in the original, "offline" means `loggedin = 0`; it includes inactive and NPC accounts, and only weapons are
  swapped (armour is untouched). The victim's attack is recomputed from their stored attack, which can drift if other
  modules change `attack`.
- The Simple Simon fallback can still give an early player a damage-12 weapon, as in the original.
- As in the bundled events, the choices stay GET links (the brief's rule 7 allows that for events).

## Original
The unconverted module and its documentation: [`classic-lotgd/randomencounter.php`](../../classic-lotgd/randomencounter.php),
[`docs/modules/randomencounter.md`](../../docs/modules/randomencounter.md).
