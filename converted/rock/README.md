# The Strange Rock

`rock.php` · **Category:** Forest Specials · **Version:** 2.0 · **Author:** Lurch

**Conversion status:** 🚧 Converted - Not Tested (Resurrection v1.1.0)

## What it does
A small forest event with no choices: the player trips over a strange rock. One time in four it is full of gold
(level x 15 gold); one time in four the thrown rock bounces off a tree into the player's head, costing a charm point,
with a news line; otherwise the player leaves it or nothing more happens.

## Installing on Resurrection
1. Copy `rock.php` into the game's `modules/` folder.
2. Resurrection only installs modules on its bundled list. Add `'rock'` to `resurrection_bundled_modules()` and
   `'rock' => '2.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`.
   A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Added the entry guard; dropped the closing `?>`.
- The charm point is taken only if the player has one. Charm is an unsigned column: strict MariaDB refuses a negative
  value and the page dies (1.1.2 on non-strict MySQL stored 0).

## Limits on Resurrection
- The event calls `page_header()` again with no title, so the forest page's title becomes the game's default title
  while the event shows, as in 1.1.2. Harmless.
- As in the original, the gold find's debug log line keeps a literal `%s` (the amount is stored as the log's target
  number instead of in the text).

## Original
The unconverted module and its documentation: [`modules/rock.php`](../../modules/rock.php),
[`docs/modules/rock.md`](../../docs/modules/rock.md).
