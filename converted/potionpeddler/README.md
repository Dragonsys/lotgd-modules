# Potion Peddler

`potionpeddler.php` · **Category:** Forest Specials · **Version:** 2.0.1 · **Author:** Oliver Brendel, text by Gyururu

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A forest event: a grinning peddler in a large coat sells potions for gems that permanently raise (or lower) the
player's maximum hitpoints. Green (1 gem) always gives +1 max HP; red (3 gems) and black (5 gems) are stronger but
can lower max HP, and black can kill. A glowing potion (10 gems, +5 max HP) and an unstable rainbow potion (3 gems:
max HP up or down, a lost forest fight, an attack/defence buff, or death) are each available on about 30% of game
days. The riskier potions need enough "leftover" max HP (max HP above level x 10).

## Installing on Resurrection
1. Unzip `potionpeddler.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `potionpeddler.php` in `modules/` and this README in `docs/potionpeddler/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `potionpeddler` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'potionpeddler'` to `resurrection_bundled_modules()` and
   `'potionpeddler' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| available_glowing | Is the glowing potion here today? (rolled each game day) | bool | 1 |
| available_rainbow | Is the rainbow potion here today? (rolled each game day) | bool | 1 |
| perday | How many potions a player can buy each day (0 for no limit); added in the conversion | int | 0 |

| Preference | Description | Type | Default |
|---|---|---|---|
| bought | Potions bought today (reset at the player's new day); added in the conversion | int | 0 |

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/potionpeddler/potionpeddler.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>` at the end of the file.
- **Purchase limit.** The original has no limit: every gem buys permanent maximum hitpoints (green: 1 gem per max
  HP; glowing: 2 gems per max HP), at a high event weight (100). A new setting, `perday`, limits how many potions a
  player can buy each game day; its default, 0, keeps the original's unlimited behaviour. Purchases are counted in
  the new pref `bought`, reset by a new `newday` hook. Once the limit is reached the peddler says he has nothing more
  for the player today, and only "Back off" is offered.
- **Gems are checked when buying.** The original checked the gems only when it offered a potion and then took them
  unchecked. `gems` is unsigned, so a negative result would stop the page on Resurrection's strict database. The
  purchase pages now check the gems (and the daily limit) again before taking them, and say "not enough funds"
  otherwise.
- **The "5th Hokage" line.** The glowing potion was "created by the 5th Hokage herself" (a Naruto reference from the
  Shinobi Legends server the module came from). It is now "brewed by the Elder Healer of the mountains herself",
  keeping the peddler's sales pitch. The rainbow potion's maker, `Orochimaru` (another Naruto name), is now "the Mad
  Alchemist" in its offer, its effect text and its buff name.
- The rainbow potion's buff had `minioncount` 1 without any minion damage, which does nothing, and Resurrection's training
  and PvP refuse such a buff without `effectmsg`/`effectnodmgmsg`; it was dropped. The buff's +5% attack and defence for 40
  rounds are unchanged.
- The lethal potion's experience loss (x 0.9) is rounded to a whole number (a float in an integer column is a PHP 8
  deprecation, fatal here). The two identical death blocks are now one helper, `potionpeddler_die()`, with the same
  texts, news line and village link.
- The max HP change is cast to an integer (`e_rand()` can return a float), and a loss never takes max HP below 1
  (unsigned column; the potions' own leftover-HP checks already keep it far above that).
- The settings are read as integers with the module named.

## Limits on Resurrection
- Death is the module's own (all gold on hand and 10% experience lost, a link to the village, which takes the dead
  player to the Shades), not the forest's.
- With the default `perday` of 0 there is no limit, as in the original.
- As in the bundled events, the choices (including the purchases) stay GET links (the brief's rule 7 allows that for
  events).
- "Is the rainbox potion here today?" keeps the original's typo in the settings page label.

## Original
The unconverted module and its documentation: [`classic-lotgd/potionpeddler.php`](../../classic-lotgd/potionpeddler.php),
[`docs/modules/potionpeddler.md`](../../docs/modules/potionpeddler.md).
