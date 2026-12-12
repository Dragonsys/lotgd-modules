# Random Doppleganger

`randop.php` · **Category:** Forest Specials · **Version:** 1.0 · **Author:** Chris Vorndran

**Conversion status:** 🚧 Converted - Not Tested (Resurrection Enhanced)

## What it does
A harmless joke event: the player hears rustling in a bush and can play the hero. A "doppelganger" of a random other
player springs out, knocks into them and drops their weapon, and the player runs off with it: their weapon *name*
becomes that player's weapon name (damage and value do not change), with a news line. The other player is not
affected. Wussing out gives 1 experience point.

## Installing on Resurrection
1. Copy `randop.php` into the game's `modules/` folder.
2. Resurrection only installs modules on its bundled list. Add `'randop'` to `resurrection_bundled_modules()` and
   `'randop' => '1.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`.
   A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 0.1 to 1.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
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
The unconverted module and its documentation: [`modules/randop.php`](../../modules/randop.php),
[`docs/modules/randop.md`](../../docs/modules/randop.md).
