# Random Doppleganger

`randop.php` · **Category:** Forest Specials · **Version:** 1.0.1 · **Author:** Chris Vorndran

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A harmless joke event: the player hears rustling in a bush and can play the hero. A "doppelganger" of a random other
player springs out, knocks into them and drops their weapon, and the player runs off with it: their weapon *name*
becomes that player's weapon name (damage and value do not change), with a news line. The other player is not
affected. Wussing out gives 1 experience point.

## Installing on Resurrection
1. Unzip `randop.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts `randop.php` in
   `modules/` and this README in `docs/randop/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `randop` 1.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'randop'` to `resurrection_bundled_modules()` and
   `'randop' => '1.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 0.1 to 1.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 1.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/randop/randop.zip>). Nothing else changed from the tested 1.0.
- Added the entry guard; dropped the closing `?>` at the end of the file.
- **The player query.** It put the player's account id and an `e_rand()` seed into the SQL text
  (`acctid<>...`, `ORDER BY RAND(...)`); the account id is now a bound parameter and the order is `ORDER BY RAND()`.
  It still picks any other account, as before.
- **No other account.** With no row (a server with one account), the original read the name, sex and weapon of
  `false` (PHP 8 warnings, fatal here). The player now pokes the bush, finds only a startled squirrel, and the event
  ends with nothing changed.
- The row's values are read as text/integer.

## Limits on Resurrection
- Live test: the random other-player query and the weapon name change.
- As in the original, the pick includes any account (inactive, locked, or an NPC account), and the weapon name stays
  until the player buys a new weapon, so it may not match the weapon's real damage.

## Original
The unconverted module and its documentation: [`classic-lotgd/randop.php`](../../classic-lotgd/randop.php),
[`docs/modules/randop.md`](../../docs/modules/randop.md).
