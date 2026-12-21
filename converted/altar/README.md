# Altar

`altar.php` · **Category:** Forest Specials · **Version:** 3.0.1 · **Author:** Unknown; converted for vers. 1.x.x and modified by ShadowRaven

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A forest event with an altar holding six items. The player grabs one, which costs a forest fight, for a 50/50 good or
bad effect on maximum hitpoints (Dagger), favor (Skull), charm (Jeweled Wand), gold and gems (Abacus) or experience and
forest fights (Book). The Crystal Lightning Bolt has eight outcomes with bigger rewards and penalties, and can kill.
Leaving the altar alone can give a few gems.

## Installing on Resurrection
1. Unzip `altar.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts `altar.php` in
   `modules/` and this README in `docs/altar/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `altar` 3.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'altar'` to `resurrection_bundled_modules()` and
   `'altar' => '3.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| leave | Gems for ignoring the altar | bool | Yes |
| lgems | Gems found when leaving | int | 2 |
| daggergain | Max hitpoints gained (Dagger) | int | 3 |
| daggerlose | Max hitpoints lost (Dagger) | int | 2 |
| skullgain | Favor gained (Skull) | int | 5 |
| skulllose | Favor multiplier on a loss (Skull) | floatrange 0-1 | .90 |
| wandgain | Charm gained (Wand) | int | 5 |
| wandlose | Charm lost (Wand) | int | 3 |
| abacusgold1 | Gold per level, low end of outcome 1 (Abacus) | int | 10 |
| abacusgold2 | Gold per level, high end of outcome 1 (Abacus) | int | 10 |
| abacusgems | Most gems in outcome 1, random 1 to this (Abacus) | int | 3 |
| abacusgold3 | Gold per level in outcome 2 (Abacus) | int | 10 |
| bookexp | Fraction of experience gained (Book) | floatrange 0-1 | .02 |
| bookff | Most forest fights gained, random 1 to this (Book) | int | 3 |
| fgain | Favor gained (Bolt) | int | 20 |
| flose | Favor multiplier on a loss (Bolt) | floatrange 0-1 | .75 |
| hpgain | Max hitpoints gained (Bolt) | int | 5 |
| attdef | Attack and defense gained (Bolt) | int | 2 |
| expgain | Fraction of experience gained (Bolt) | floatrange 0-1 | .15 |
| explose | Fraction of experience lost (Bolt) | floatrange 0-1 | .15 |
| death | Players can die (Bolt) | bool | Yes |

No player preferences.

## Changes from the original
- Version raised from 2.4 to 3.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 3.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/altar/altar.zip>). Nothing else changed from the tested 3.0.
- Replaced the short open tag `<?` with `<?php`; added the entry guard; dropped the closing `?>`.
- Removed the `<br>` tags from the author text (it is shown escaped).
- The fractional settings `skulllose`, `bookexp`, `flose`, `expgain` and `explose` were declared `int` with defaults
  such as `.90`, which do not fit the type, so the settings could not be saved. They are now `floatrange,0,1,.01`
  with the same defaults.
- Every setting is cast to an integer or a float before it is used in arithmetic or `e_rand()` (PHP 8 throws on `''`).
- Favor and experience results are rounded to whole numbers (`(int)round()`): favor multiplied by the skull or bolt
  multiplier, the book's experience, the bolt's experience gain and loss, and the 5% experience loss on death. 1.1.2's
  database rounded the stored value the same way; the Book's message now shows the whole number too.
- Every grab's forest fight cost stops at 0, and max hitpoints (Dagger), charm (Wand), favor and experience losses stop
  at 0: these columns are unsigned and Resurrection's strict database refuses a negative value.
- "Leave the Altar undisturbed" with `leave` off now clears the event explicitly (1.1.2 left `specialinc` set; see the
  doc's Notes). The page has no links, so the forest menu shows.
- The death news line is written with `%s` placeholders instead of joining the player's name into the format text.

## Limits on Resurrection
- As in the original, the event has weight 100 and no daily limit.
- The bolt's death is the module's own: dead, all gold and 5% experience lost, with a "Daily News" link.
- As in the bundled events, the choices stay GET links (the brief's rule 7 allows that for events).

## Original
The unconverted module and its documentation: [`classic-lotgd/altar.php`](../../classic-lotgd/altar.php),
[`docs/modules/altar.md`](../../docs/modules/altar.md).
