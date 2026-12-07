# Violet Pond

`violetpond.php` · **Category:** Forest Specials · **Version:** 2.0 · **Author:** Robert

**Conversion status:** 🚧 Converted - Not Tested (Resurrection v1.1.0)

## What it does
A one-screen forest event with no choices: the player comes across Violet (or, for female players, Seth) skinny
dipping in a pond, is caught peeking from behind a tree, and loses 1 charm. The two names are settings.

## Installing on Resurrection
1. Copy `violetpond.php` into the game's `modules/` folder.
2. Resurrection only installs modules on its bundled list. Add `'violetpond'` to `resurrection_bundled_modules()` and
   `'violetpond' => '2.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`.
   A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.

## Settings
| Setting | Type | Description | Default |
|---|---|---|---|
| male | (none, read as text) | Name female players see in the pond | Seth |
| female | (none, read as text) | Name male players see in the pond | Violet |

No player preferences.

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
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
The unconverted module and its documentation: [`modules/violetpond.php`](../../modules/violetpond.php),
[`docs/modules/violetpond.md`](../../docs/modules/violetpond.md).
