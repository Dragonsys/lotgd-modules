# Poked

`poked.php` · **Category:** Forest Specials · **Version:** 2.0 · **Author:** Robert

**Conversion status:** 🚧 Converted - Not Tested (Resurrection Enhanced)

## What it does
A small forest event: someone pokes the player and runs off. A quarter of the time it is one of five named people
(set in the settings, default Seth, Violet, Cedrik, Ramius and Sir Robert), which makes a news line and has an
effect: 1 in 5 each the player gains `reward` charm, loses `reward` hitpoints (only if they have more than that) or
finds `reward` gold; otherwise nothing happens. The other times a fairy, a small boy or a goblin pokes them, with no
effect.

## Installing on Resurrection
1. Copy `poked.php` into the game's `modules/` folder.
2. Resurrection only installs modules on its bundled list. Add `'poked'` to `resurrection_bundled_modules()` and
   `'poked' => '2.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`.
   A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| name1 - name5 | Names of the people who can poke the player | text | `` `6Seth``, `` `%Violet``, `` `3Cedrik``, `` `4Ramius``, `` `&Sir Robert`` |
| reward | Charm, gold or HP gained or lost | range 1-10 | 1 |

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Added the entry guard; dropped the closing `?>` at the end of the file.
- **The effects now apply.** `poked()` did not declare `global $session`, so in 1.1.2 the charm, gold and hitpoint
  changes went to a local variable and were lost (and the HP check always read 0, so it always said "being poked had
  no effect"). It now declares it, so the named poker's effect happens as the texts say: +`reward` charm,
  -`reward` hitpoints (only when the player has more than `reward`, so never below 1), or +`reward` gold.
- `reward` is cast to an integer (settings are stored as text; PHP 8 refuses text in arithmetic).
- The settings are read with the module named in `get_module_setting()`; `$who` starts empty.
- The news line passes the two names as arguments (`addnews("... %s ... %s", $name, $who)`) instead of putting them
  into the format text, so a `%` in a name cannot break it.

## Limits on Resurrection
- None known. As in the original, the hitpoint loss only happens to a player with more than `reward` hitpoints.

## Original
The unconverted module and its documentation: [`modules/poked.php`](../../modules/poked.php),
[`docs/modules/poked.md`](../../docs/modules/poked.md).
