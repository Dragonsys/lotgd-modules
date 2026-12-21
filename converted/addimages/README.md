# Add Images

`addimages.php` · **Category:** PQcomp · **Version:** 2.0.1 · **Author:** Lonny Luberts

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Shows a centred picture at the top of common places (village, inn, forest search, gardens, graveyard, gypsy, lodge,
new day, rock, stables, dragon kill), with a separate "drunk" picture when the player's drunkenness (from the bundled
`drinks` module) is 50 or more. Each place is turned on by a setting, and players can turn the pictures off in their
preferences. No images are included: you supply your own.

## Installing on Resurrection
1. Unzip `addimages.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `addimages.php` in `modules/` and this README in `docs/addimages/`.
2. Put your own GIFs in the game's `images/` folder, named `village-desc`, `dragonkill`, `forestsearch`, `gardens`,
   `graveyard`, `gypsy`, `inn-desc`, `lodge`, `newday`, `rock` and `stables-desc`, each with a `...drunk.gif`
   variant (for example `gardens.gif` and `gardensdrunk.gif`).
3. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `addimages` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'addimages'` to `resurrection_bundled_modules()` and
   `'addimages' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
4. In the game, open the Modules page and its Not installed list, install the module, then activate it, and turn on
   the places you have images for.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| village-desc, dragon, forest, gardens, graveyard, gypsy, inn-desc, lodge, newday, rock, stables-desc | Show the image for that place | bool | No |
| village-descdrunk, dragondrunk, forestdrunk, ... (one per place) | "Image Drunk" switches; never read (the drunk picture is chosen automatically) | bool | No |

| Preference | Description | Type | Default |
|---|---|---|---|
| showimages | Display Location Images? | bool | Yes |

## Changes from the original
- Version raised from 1.13 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/addimages/addimages.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard.
- Removed the closing `?>` at the end of the file.
- **Bug fix that changes what the module does:** the on/off check used the hook name as the setting name, so the
  `dragon` and `forest` settings (hooks `dragonkill` and `forestsearch`) could never turn their pictures on. Those two
  hooks now read the `dragon` and `forest` settings. The image file names are unchanged (`dragonkill.gif`,
  `forestsearch.gif`).
- The drunkenness preference is cast to an integer before it is compared.
- **Player options page.** Resurrection's Preferences page refuses every module preference a player posts, so while
  this module was active nobody could save Preferences. The player preference lost its `user_` prefix
  (`user_addimages` → `showimages`) and moved to the module's own page, `runmodule.php?module=addimages&op=options`: a POST form with a one-use
  action token, linked as "Location images" under "Module Options" on Preferences. Installing or reinstalling the module
  moves each player's stored value to the new name.

## Limits on Resurrection
- The `...drunk` settings still do nothing, as in the original.
- Images must be in the game's own `images/` folder (the Content Security Policy allows only the game's own images).
- Resurrection already shows a scene picture above each player page; these pictures appear in the page text below it.

## Original
The unconverted module and its documentation: [`classic-lotgd/addimages.php`](../../classic-lotgd/addimages.php),
[`docs/modules/addimages.md`](../../docs/modules/addimages.md).
