# The Sky

`landsky.php` · **Category:** General · **Version:** 2.0.1 · **Author:** CortalUX, with modifications by Lonnyl

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A decoration: a small window (50 pixels wide) onto a wide sky picture, moved along by the game's time of day, with a label
under it (Night, Morning, Noon, Afternoon, Evening). It shows in the village description, in the forest, in the Land of
the Shades and the graveyard (dead players see a darker sky with labels such as "Torment"), and optionally on the login
page above or below the login form. If the Moons module is active, the sky can block it by day and say that it is too
bright to make out the moon(s).

## Installing on Resurrection
1. Unzip `landsky.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts `landsky.php`
   in `modules/`, its pictures in `images/landsky/` and this README in `docs/landsky/`. Without
   `images/landsky/sky.png` the module shows nothing.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `landsky` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'landsky'` to `resurrection_bundled_modules()` and
   `'landsky' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| moonBlock | Block the Moons module during the day (and say so) | Yes |
| showhome | Show the sky on the login page: No, Above Login, Below Login | No |

| Preference (per player) | Description | Default |
|---|---|---|
| user_showsky | View the sky in the village | Yes |

## Changes from the original
- Version raised from 1.5 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/landsky/landsky.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard and removed the closing `?>`.
- **The picture's markup.** 1.1.2 cut the sky out with a `<div>` and an `<img>` that both carried `style` attributes, and
  the game's Content Security Policy refuses inline style. The same 50 pixel window is now an inline SVG: its view box is
  the window (moved by the time of day exactly as the original moved the picture), it draws the background tile three
  times and then `sky.png` (or `deadsky.png`) on top at the original's width (the picture's width plus 50), all loaded
  from the game's own `images/landsky/` folder, which the policy allows. The frame around it is still the original table.
- Settings and the preference are read as numbers; `showhome` gets the default `0` (what the original acted as when it
  had none). The offset is a whole number (`round()` returned a float).
- `$session['user']['alive']` and `loggedin` are read with a fallback, so a visitor's page cannot fail on a missing key.
- The labels are now translated (the original called `translate_inline()` on the list and threw the result away).
- The module's original `readme.txt` (0.9.8 install notes) is not included; the steps above replace it.

## Limits on Resurrection
- The check against the racedwarf and racespecialtyreptile villages only matters with the Cities module, which
  Resurrection does not have; it does nothing harmful here.
- The `journey-desc` hook never fires on Resurrection (it belongs to Cities' travel); the registration is kept and is
  harmless.
- The Moons module is not part of Resurrection; the block and its sentence only work if a Moons module is installed.
- The module's own page (`runmodule.php?module=landsky`) is empty, as in the original; nothing links to it.

## Original
The unconverted module and its documentation: [`classic-lotgd/landsky.php`](../../classic-lotgd/landsky.php),
[`classic-lotgd/landsky/`](../../classic-lotgd/landsky/), [`docs/modules/landsky.md`](../../docs/modules/landsky.md).
