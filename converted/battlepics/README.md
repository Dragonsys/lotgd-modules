# Battlepics

`battlepics.php` · **Category:** General · **Version:** 2.0.1 · **Author:** Melisande, mod. by Dorian and eph

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Shows a picture of the opponent on battle pages, chosen by the creature's name and level, with default pictures for
forest, graveyard, master, PvP and Green Dragon fights. Pictures can be turned off per kind of fight by staff and per
player. About 45 creature pictures and five default pictures come with it.

## Installing on Resurrection
1. Unzip `battlepics.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `battlepics.php` in `modules/`, its pictures in `images/battlepics/` and this README in `docs/battlepics/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `battlepics` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'battlepics'` to `resurrection_bundled_modules()` and
   `'battlepics' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

To add pictures, put them in `images/battlepics/` named `<level>_<name>.<jpg|png|gif>` (or `lev<level>_<name>...`),
`grave_<name>...` for graveyard foes, or `special_<name>...` for any fight; `<name>` is the creature's name in lower
case with spaces and other non-word characters (colour codes too) removed.

## Settings
| Setting | Description | Default |
|---|---|---|
| allowforestpics | Pictures in forest fights | Yes |
| allowgravepics | Pictures when tormenting in the graveyard | Yes |
| allowtrainpics | Pictures when fighting a master | Yes |
| allowpvppics | Pictures in PvP fights | No |
| allowdragonpics | Picture when fighting the Green Dragon | Yes |
| defaultbattlepic | Picture when none exists for a forest creature | forest.jpg |
| defaultgravepic | Picture when none exists for a graveyard foe | graveyard.jpg |
| defaultmasterpic | Picture when none exists for a master | master.jpg |
| defaultpvppic | Picture in PvP fights | pvp.jpg |
| dragonpic | Picture when fighting the Green Dragon (when no level/name picture matches) | lev18_thegreendragon0.jpg |
| battlepicdir | The pictures' folder (shown only) | images/battlepics/ |

| Player preference | Description | Default |
|---|---|---|
| display | Show pictures of opponents during fights (set on the "Battle pictures" page under Preferences → Module Options) | Yes |

## Changes from the original
- Version raised from 1.1 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/battlepics/battlepics.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>`.
- **Removed the "download" snippet** at the top of the file: a request for `modules/battlepics.php?op=download`
  printed the module's source, and it read `$_GET['op']` raw on every load (an undefined-index warning, fatal on
  Resurrection). The `download` link in the module info is left for the shipping step to blank.
- **Bare constants fixed** (`httpget(id)`, `$bp_badguy[creaturename]`, `[creaturelevel]`: fatal on PHP 8). The unused
  `httpget(id)` read and the unused globals are gone, as are undefined variables (`$bp_pattern`, `$matches`,
  `$matched`, `$bp_pagetype`).
- **The battle hook's enemy list.** Resurrection's `battle` hook passes the list of enemies (`battle.php`); the
  original read it as one creature, so only the default picture could show. The picture is now that of the targeted
  enemy (else the first).
- **Kind of fight from the stored fight.** The original matched the page's name (`forest.php`, `graveyard.php`,
  `train.php`, `pvp.php`, `dragon.php`); on Resurrection fights run through route files, so the module reads the
  fight's own type (`$options['type']`: forest, graveyard, train, pvp, dragon). Fights handed to the forest by modules
  count as forest fights.
- **`dragonpic` is read.** It was never used; it is now the default picture for Green Dragon fights. Its default is
  the bundled `lev18_thegreendragon0.jpg` (the original's `18_thegreendragon0.jpg` did not exist).
- **The bundled pictures are found.** They are named `lev1_...`, `lev2_...`, but the code looked only for `1_...`,
  `2_...`, so none was ever shown without renaming. The lookup now tries `<level>_<name>`, then `lev<level>_<name>`,
  then `special_<name>`, each as jpg, png and gif.
- **Pictures moved to `images/battlepics/`.** The original's folder was `./battlepics/` in the game root (the archive
  kept them in `modules/battlepics/`). Resurrection's sample server rules refuse every request under `modules/`, and
  `images/` is served, so the pictures live in the game's `images/battlepics/` (as `nationflag` did). The files are
  unchanged. The folder is fixed in the code; the `battlepicdir` setting only shows it.
- **Every picture stays in that folder.** A picture is shown only when its name is a plain file name (letters,
  digits, `_`, `.`, `-`, ending in `.jpg`, `.png` or `.gif`, no folder and no `..`) and the file exists there; that
  includes the default-picture settings. The address is URL-encoded and escaped, and the picture has the foe's name
  as `alt` text.
- **Settings declared properly.** The default-picture settings had the type `255 chars`, which Resurrection refuses
  (the module could not be configured); they are `string,255` now. `allowforestpics` had the default `true`; it is `1`.
  The defaults are in the declarations: `battlepics_install()` no longer writes them (it overwrote the staff's choices
  at every reinstall or upgrade), and the unused `defaultuserprefs` setting is gone.
- **Player options page.** Resurrection's Preferences page refuses every module preference a player posts, so while
  this module was active nobody could save Preferences. The preference lost its `user_` prefix
  (`user_display` → `display`) and moved to the module's own page, `runmodule.php?module=battlepics&op=options`: a POST
  form with a one-use action token, linked as "Battle pictures" under "Module Options" on Preferences. Installing or
  reinstalling the module moves each player's stored value to the new name.

## Limits on Resurrection
- **Overlap with the core:** Resurrection's battle cards already show a portrait for each foe (by creature, master,
  dragon or race, `assets/portraits/`). This module's picture is shown in addition, at the top of the battle log.
- The picture shows on each round's page of a fight, as before.
- Creature names that differ from the original game's (the pictures match 1.1.2's creature names) get the default
  picture.

## Original
The unconverted module and its documentation: [`classic-lotgd/battlepics.php`](../../classic-lotgd/battlepics.php),
[`classic-lotgd/battlepics/`](../../classic-lotgd/battlepics/), [`docs/modules/battlepics.md`](../../docs/modules/battlepics.md).
