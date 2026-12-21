# Battlepics

`classic-lotgd/battlepics.php` · **Category:** General · **Version:** 1.1 · **Author:** Melisande, mod. by Dorian and eph
**Requires:** None
**Source:** battlepics0.zip from dragonprime-reborn.ca

## Summary
Shows a picture of the opponent at the top of battle pages, chosen by creature name and level, with default pictures for forest, graveyard, master and PvP fights. Players can turn it off.

## Resurrection compatibility
**Not planned for conversion.** The bundled set has only about 45 old, low-resolution creature pictures, so most fights would show a default picture.

## What it does
- On every battle page it looks for an image file in the `battlepicdir` folder (default `./battlepics/` in the game root) named `<level>_<creaturename>.<jpg|png|gif>`, where the name is lowercased with spaces and non-word characters removed (e.g. `2_scarecrow.jpg`). Graveyard fights use `grave_<name>`, and any fight also matches `special_<name>`.
- If no match, it shows a default: `defaultgravepic` in the graveyard, `defaultmasterpic` in training, `defaultpvppic` in PvP, otherwise `defaultbattlepic`.
- Fight types can be disabled by setting (forest, graveyard, train, PvP, dragon); the check is a match of the current script name (`forest.php`, `graveyard.php`, `train.php`, `pvp.php`, `dragon.php`). Fights run from `runmodule.php` always get pictures.
- The image is printed left-aligned with raw HTML.
- **Install step:** create a `battlepics` folder in the game root and copy pictures there. The archive's pictures are in `modules/battlepics/` (forest.jpg, graveyard.jpg, master.jpg, pvp.jpg, darkforest.jpg and about 45 creature pictures). The creature pictures are named `lev1_...`, `lev2_...` etc., but the code looks for `1_...`, `2_...`, so they must be renamed (drop the `lev` prefix) to be found.

## Settings
| Setting | Description | Default |
|---|---|---|
| allowforestpics | Show images in forest fights | true (install) |
| allowgravepics | Show images when tormenting in the graveyard | true (install) |
| allowtrainpics | Show images when fighting a master | true (install) |
| allowpvppics | Show images in PvP fights | false (install) |
| allowdragonpics | Show image when fighting the Green Dragon | true (install) |
| defaultbattlepic | Default image for a live creature | forest.jpg |
| defaultgravepic | Default graveyard image | graveyard.jpg |
| defaultmasterpic | Default master image | master.jpg |
| defaultpvppic | Image for PvP | pvp.jpg |
| dragonpic | Image for the Green Dragon | 18_thegreendragon0.jpg |
| battlepicdir | Image folder (view only) | ./battlepics/ |

Defaults are written by `battlepics_install()`; install also sets an unused `defaultuserprefs` setting.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| user_display | Show pictures of opponents during fights | 1 |

## Hooks
- `battle`: picks and prints the picture.

## Database & files
No tables. Reads image files from `battlepicdir`. Bundled images in `modules/battlepics/`.

## Notes
- The `dragonpic` setting is never read; the dragon is found only through the normal `<level>_<name>` lookup.
- The hook treats `$args` as a single badguy array (`$args[creaturename]`). On 1.1.x cores where the `battle` hook passes a list of enemies, the creature-specific lookup will not find a name and only the default picture will show.
- Uses bare constants (`httpget(id)`, `$bp_badguy[creaturename]`), which are fatal on PHP 8.
- The file starts with a "download" snippet: requesting `modules/battlepics.php?op=download` directly prints the module source. It also reads `$_GET['op']` on every load (notice when unset).
