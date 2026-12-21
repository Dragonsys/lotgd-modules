# Oli the Dancing Bear

`olibear.php` · **Category:** Forest Specials · **Version:** 2.0.1 · **Author:** Oliver Brendel

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A forest event: a small circus woman asks the player to liven up her lazy dancing bear (named by the `olibearname`
setting). After agreeing, a coin flip decides whether a large crowd gathers, which triples the gold for the rest of the
encounter. Each poke or dance costs a forest fight and can earn gold from the crowd, with random effects on hitpoints,
charm, experience, forest fights and buffs. Walking away can give a forest fight or some gold. The text was translated
from German.

## Installing on Resurrection
1. Unzip `olibear.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts `olibear.php`
   in `modules/` and this README in `docs/olibear/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `olibear` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'olibear'` to `resurrection_bundled_modules()` and
   `'olibear' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| loss | Experience lost to the bear's licking (percent, 1-20) | 3 |
| gold | Base gold per level (10-100, steps of 5) | 20 |
| olibearname | Name of the bear (colour codes allowed; the texts treat him as male) | Oli |
| leck | Experience licked away so far (view only) | |

No player preferences.

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/olibear/olibear.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>`.
- Translated every player-visible text (outputs, nav labels, the news line, the buff names and messages) and the
  settings' labels from German into plain English, keeping the meaning, tone and colour codes; the module name
  "Oli der Tanzbär" is now "Oli the Dancing Bear". The buffs are now "Roar" ("Gebrüll") and "Elation"
  ("Hochgefühl"). The file is saved as UTF-8 (the original was Latin-1). Setting keys and the op values in the links
  (`comeclose`, `japp`, `pieksen`, `tanzen`, `walk`) are unchanged.
- The helpers `oli_addgold()` and `oli_nav()` are now `olibear_addgold()` and `olibear_nav()`, so they cannot clash
  with other code. They take the bear's name and the crowd multiplier as arguments instead of reading the globals
  `$olibear` and `$value`, which the event no longer sets (`$value` and `$link` were generic global names).
- Dead-end branches fixed (doc Notes):
  - Poke, "the bear doesn't budge": the original stopped (`break`) before offering the next choice, so the encounter
    ended silently. It now offers poke, dance and walk away like every other poke result.
  - Poke, "the bear roars": the original stopped before its own "return to the village" link and before clearing the
    event, so the forest menu showed instead. It now ends the event and shows the village link, as the code intended.
- The crowd multiplier from the `mode` link value is read as a whole number, and anything but 3 counts as 1 (the
  only values the event's links carry; forced navigation already keeps players from editing it). An empty value would
  have been a TypeError in PHP 8.
- Buffs: dropped `"minioncount"=>1` from both. Neither buff has minion damage, so on 1.1.2 it did nothing; on
  Resurrection it made each forest round read a missing `effectnodmgmsg` (a fatal warning), and training and PvP refuse
  a minion buff without its effect messages. The minion never did anything, so nothing the player sees changes.
  The rest of each buff (name, 30 rounds, attack and defence ×0.8 or ×1.2, round and wear-off messages, schema) is
  as before and in the format `apply_buff()` accepts.
- Forest fights, charm and experience are reduced only down to 0 (unsigned columns; strict MariaDB refuses a
  negative value): each poke or dance takes one turn with `max(0, ...)`, the charm loss and the turn loss are capped.
- Numbers cast to whole numbers where a float or text reached gold, hitpoints, turns or experience (PHP 8
  deprecations): the can's damage, the turn loss, the gold earned and the experience licked away (rounded, as 1.1.2's
  MySQL stored it). The `leck` total adds whole numbers; an existing total with decimals is kept.
- The `gold`, `loss` and `leck` settings are cast to numbers before use (`''` in arithmetic is a TypeError in PHP 8),
  and the bear's name to text.

## Limits on Resurrection
- The buff names and messages contain the bear's name directly (as in the original), so the translation tool sees a
  different text for each name.

## Original
The unconverted module and its documentation: [`classic-lotgd/olibear.php`](../../classic-lotgd/olibear.php),
[`docs/modules/olibear.md`](../../docs/modules/olibear.md).
