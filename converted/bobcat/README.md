# bobcat

`bobcat.php` · **Category:** Forest Specials · **Version:** 2.0 · **Author:** Gator, based on tutorial by Shannon Brown

**Conversion status:** 🚧 Converted - Not Tested (Resurrection v1.1.0)

## What it does
A one-line forest event: a bobcat stalks the player, who drops a gem in the dirt while running away. The loss is
written to the debug log.

## Installing on Resurrection
1. Copy `bobcat.php` into the game's `modules/` folder.
2. Resurrection only installs modules on its bundled list. Add `'bobcat'` to `resurrection_bundled_modules()` and
   `'bobcat' => '2.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`.
   A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 1.1 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Added the entry guard; dropped the closing `?>`.
- The author text had a line break in it; it is now on one line ("Gator, based on tutorial by Shannon Brown").
- The gem is taken only if the player has one. Gems are an unsigned column: 1.1.2 on a non-strict MySQL stored the
  original's -1 as 0, but Resurrection's strict MariaDB refuses a negative value and the page dies. A player with no
  gems still sees the message and keeps 0, as in 1.1.2.

## Limits on Resurrection
- The `travel` event registration (chance 20) is kept but never fires: travel events belong to the Cities module,
  which Resurrection does not have. It is harmless.

## Original
The unconverted module and its documentation: [`modules/bobcat.php`](../../modules/bobcat.php),
[`docs/modules/bobcat.md`](../../docs/modules/bobcat.md).
