# Village Idiot Pak

`villageidiot.php` · **Category:** Forest Specials · **Version:** 3.0.1 · **Author:** Robert

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Six short, single-page forest encounters with the Village Idiot, shown in turn (1 to 6, then back to 1): a poisonous
snake, dragon-poo mud balls, a hornet nest, a fall from a tree, a skunk and berries in poison ivy. Each has a chance to
cost the player a little: forest fights, hitpoints or charm, as the settings say.

## Installing on Resurrection
1. Unzip `villageidiot.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `villageidiot.php` in `modules/` and this README in `docs/villageidiot/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `villageidiot` 3.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'villageidiot'` to `resurrection_bundled_modules()` and
   `'villageidiot' => '3.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| turnlose | Forest fights lost (snake) | range 1-10 | 1 |
| hplose | Hitpoints lost (snake, hornets, fall) | range 2-10 | 2 |
| chlose | Charm lost (mud balls, skunk) | range 1-10 | 2 |

| Preference | Description | Type | Default |
|---|---|---|---|
| event | Which encounter comes next (1-6) | int | 1 |

## Changes from the original
- Version raised from 2.1 to 3.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 3.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/villageidiot/villageidiot.zip>). Nothing else changed from the tested 3.0.
- Added the entry guard; dropped the closing `?>` at the end of the file.
- Removed the colour code from the author (it is shown escaped).
- **Events 2 and 5 (charm):** `$session['user']['charm']-=chlose;` was missing the `$`: an undefined constant, a fatal
  error on PHP 8 (on PHP 7 it lost no charm). It now takes `chlose` charm as intended, never below 0.
- **Event 3 (hornets):** the check `hitpoints >= hplose` was missing the `$` (fatal on PHP 8); fixed.
- **Event 6 (berries):** `if ($randx==1 or 4)` was always true; it is now `$randx==1 || $randx==4` (the berry shown
  is the same as before: blueberry for 1 and 4). The 10% hitpoint loss is rounded to a whole number (a float in an
  integer column is a PHP 8 deprecation, fatal here).
- **Hitpoint losses leave at least 1 hitpoint** (all of them, through one helper). Event 1 could bring a player with
  few hitpoints to 0 or below without killing them, a state in which Resurrection's forest refuses every search; the
  event has no death, so the loss now stops at 1 hitpoint. Events 3, 4 and 6 already checked the player's hitpoints
  first, but could still leave exactly 0; they stop at 1 too.
- The forest fight loss is kept at 0 or more (unsigned column).
- Settings and the preference are cast to integers (they are stored as text); the random rolls too. The module is
  named in every `get_module_setting()`/`get_module_pref()`/`set_module_pref()`.

## Limits on Resurrection
- The install and uninstall messages are kept; whether the Modules page shows them depends on that page.
- The rotation is per player and only moves on when the event fires, as in the original.

## Original
The unconverted module and its documentation: [`classic-lotgd/villageidiot.php`](../../classic-lotgd/villageidiot.php),
[`docs/modules/villageidiot.md`](../../docs/modules/villageidiot.md).
