# Creature Addon

`creatureaddon.php` · **Category:** General · **Version:** 2.0.1 · **Author:** Billie Kennedy

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Lets staff give each creature, in the creature editor, extra hitpoints, attack, defence and gold, a chance of dropping
an extra gem (with its own message), a full description and a picture. When a player meets the creature its bonuses
are added, and its picture and description are shown (players can turn these off). When the creature is killed the
player may find the extra gem.

## Installing on Resurrection
1. Unzip `creatureaddon.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `creatureaddon.php` in `modules/` and this README in `docs/creatureaddon/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `creatureaddon` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'creatureaddon'` to `resurrection_bundled_modules()` and
   `'creatureaddon' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

Each creature's extras are set in the creature editor (edit a creature, then its "Creature Addon" module link).
Pictures go in the game's own `images/` folder.

## Settings
| Creature preference | Description | Default |
|---|---|---|
| addhit | Extra hitpoints | 0 |
| addattack | Extra attack | 0 |
| adddefense | Extra defence | 0 |
| addgold | Extra gold | 0 |
| gemchance | Chance of an extra gem when it is killed (%) | 0 |
| gemmessage | Message shown with the extra gem (no message, no gem) | (empty) |
| description | The creature's description | (empty) |
| image | Picture file name in `images/` (e.g. `creature.jpg`) | (empty) |

| Player preference | Description | Default |
|---|---|---|
| showimages | Show creature pictures and descriptions during combat (set on the "Creature images" page under Preferences → Module Options) | **Yes** (original No) |

## Changes from the original
- Version raised from 1.1 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/creatureaddon/creatureaddon.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>`.
- **Gem chance fixed.** The gem roll read `get_module_setting("gemchance")`, a setting that does not exist, so no gem
  was ever found. It now reads the creature's `gemchance` preference.
- **The gem only for real creatures.** The gem roll runs only for forest and graveyard foes with a creatures-table id
  (1 to 2147483646); a master, whose id is the masters table's, otherwise found the gem of the creature with the same
  id (found in live testing).
- **The images preference is respected.** The original never checked the player's preference: pictures and
  descriptions always showed. Now they show only while it is on. Its default is now **Yes**, so players see what
  they saw before until they turn it off. Resurrection has no core "show images" preference.
- **Player options page.** Resurrection's Preferences page refuses every module preference a player posts, so while
  this module was active nobody could save Preferences. The preference lost its `user_` prefix
  (`user_showimages` → `showimages`) and moved to the module's own page, `runmodule.php?module=creatureaddon&op=options`:
  a POST form with a one-use action token, linked as "Creature images" under "Module Options" on Preferences.
  Installing or reinstalling the module moves each player's stored value to the new name. The preferences' note was
  renamed (`user_note` → `imagesnote`) so it no longer shows on the Preferences page.
- **Description and gem message are arguments.** Both were passed to `output()` as the format string; they are now
  passed as `%s` arguments (colour codes still work).
- **The dead popup is gone.** `creatureaddon_run()` showed a description popup from an undefined global `$args` and
  nothing linked to it; the module's page now serves only the player options above (anything else is refused, 404).
- The picture's file name must be a plain file name (letters, digits, space, `_`, `.`, `-`; `.gif`, `.jpg`, `.jpeg`,
  `.png` or `.webp`; no folder, no `..`), so it always comes from the game's `images/` folder; it is URL-encoded and
  escaped, and the picture has the creature's name as `alt` text. The table's markup keeps its HTML attributes.
- The bonuses are added as integers, and the creature id from the hooks is read with `?? 0`; each lookup names the
  module.
- The creature editor note "Use the entire file name, ie ..." held a comma, which splits a declaration; it is reworded.

## Limits on Resurrection
- **Creature preferences work:** Resurrection's creature editor lists each module's `prefs-creatures` and saves them
  with typed checks.
- The bonuses apply through the `creatureencounter` hook, which the forest fires for creatures from the creatures
  table (and some events); module-made foes handed to the forest skip it.
- The picture and description show on the page where the creature is met, above the battle.
- Resurrection's battle cards already show a portrait for each creature (`assets/portraits/creature/<id>.svg`); this
  module's picture is shown in addition.

## Original
The unconverted module and its documentation: [`classic-lotgd/creatureaddon.php`](../../classic-lotgd/creatureaddon.php),
[`docs/modules/creatureaddon.md`](../../docs/modules/creatureaddon.md).
