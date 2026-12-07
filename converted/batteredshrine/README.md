# Battered Shrine

`batteredshrine.php` · **Category:** Forest Specials · **Version:** 2.0 · **Author:** Robert

**Conversion status:** 🚧 Converted - Not Tested (Resurrection v1.1.0)

## What it does
A forest event at a shrine a dragon has wrecked. The knight there asks for a gem (or more, by setting); if the player
gives it, one of three squire archers joins them as an attack buff (x1.2) for 16, 14 or 12 rounds. Refusing, or not
having the gems, changes nothing. The module counts how many times each player donated.

## Installing on Resurrection
1. Copy `batteredshrine.php` into the game's `modules/` folder.
2. Resurrection only installs modules on its bundled list. Add `'batteredshrine'` to `resurrection_bundled_modules()` and
   `'batteredshrine' => '2.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`.
   A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| gemcost | Cost in gems to get a squire (1-25) | 1 |

| Preference | Description | Default |
|---|---|---|
| totalgems | Total times the player gave gems | 0 |

## Changes from the original
- Version raised from 1.1 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Added the entry guard; dropped the closing `?>`.
- The gem cost setting is cast to an integer before it is compared and subtracted.
- Removed the empty global functions `richard_run()`, `henry_run()` and `patrick_run()`: nothing calls them, and they
  would stop the game with a "cannot redeclare" error if any other module defined a function of the same name.

## Limits on Resurrection
- `totalgems` still counts donations, not gems, when `gemcost` is above 1 (as in the original).

## Original
The unconverted module and its documentation: [`modules/batteredshrine.php`](../../modules/batteredshrine.php),
[`docs/modules/batteredshrine.md`](../../docs/modules/batteredshrine.md).
