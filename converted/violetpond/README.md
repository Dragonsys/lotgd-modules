# Violet Pond

`violetpond.php` · **Category:** Forest Specials · **Version:** 2.0.1 · **Author:** Robert

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A one-screen forest event with no choices: the player comes across Violet (or, for female players, Seth) skinny
dipping in a pond, is caught peeking from behind a tree, and loses 1 charm. The two names are settings.

## Installing on Resurrection
1. Copy `violetpond.php` into the game's `modules/` folder.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `violetpond` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'violetpond'` to `resurrection_bundled_modules()` and
   `'violetpond' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Type | Description | Default |
|---|---|---|---|
| male | (none, read as text) | Name female players see in the pond | Seth |
| female | (none, read as text) | Name male players see in the pond | Violet |

No player preferences.

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/violetpond/violetpond.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard.
- Removed the closing `?>` at the end of the file.
- **Bug fix:** `$session[user][sex]` and `$session[user][charm]` used bare words as array keys, which is a fatal
  error in PHP 8; they are now quoted (`$session['user']['sex']`, `$session['user']['charm']`). The event could not run
  on PHP 8 before this.
- The charm loss only happens while the player has charm above 0 (the column is unsigned and strict MariaDB would
  refuse a negative; non-strict MySQL stored 0, so play is the same). The message still says charm was lost.

## Limits on Resurrection
None known. The two settings have no field type in their declaration; Resurrection treats that as plain text, so they
can be saved.

## Original
The unconverted module and its documentation: [`classic-lotgd/violetpond.php`](../../classic-lotgd/violetpond.php),
[`docs/modules/violetpond.md`](../../docs/modules/violetpond.md).
