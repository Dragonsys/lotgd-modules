# Frosty the Snowman

`frosty.php` · **Category:** Village Specials · **Version:** 2.0 · **Author:** Talisman

**Conversion status:** 🚧 Converted - Not Tested (Resurrection Enhanced)

## What it does
A winter village event in the configured village. A crying girl asks the player to rebuild her melted snowman. Helping costs a turn and pays one of: two extra forest fights, a gem or 20 gold per level. Not helping can bring a bobsled hit, the loss of a turn (or a charm if there are no turns), the loss of 40% of the gold carried, or nothing. Ignoring the girl has a one in four chance of a slip on the ice for 10% of the current hitpoints. A player who already rebuilt Frosty today only sees the girl dancing.

## Installing on Resurrection
1. Copy `frosty.php` into the game's `modules/` folder.
2. Resurrection only installs modules on its bundled list. Add `'frosty'` to `resurrection_bundled_modules()` and
   `'frosty' => '2.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`.
   A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| rawchance | Raw chance of encountering Frosty (5 to 100) | 50 |
| frostyloc | Where Frosty appears (village name) | the game's village name |

Preference: `seentoday` (has rebuilt Frosty today, 0).

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Added the entry guard and dropped the closing tag.
- The `location` setting type is not supported, so `frostyloc` is a text setting that defaults to the village name.
- The chance was worked out by a function on every draw (`rawchance` in the village of `frostyloc`, 0 elsewhere), which Resurrection refuses. The event is registered with a plain number and a `collect-events` hook sets it to the `rawchance` setting in that village and to 0 elsewhere. An event the administrator set to 0 stays off.
- `frosty_install()` now returns `true`; the original returned nothing.
- Charm and gold never go below 0 (the original could take charm below 0), and hitpoint losses are rounded to whole numbers.
- A player who tries the help address with no turns, or after rebuilding, is sent to the talk or entrance page.

## Limits on Resurrection
- Like the original, there is no hook that follows a village rename, so `frostyloc` has to be changed by hand after one.
- The choices are GET links, as the game's own random events use.

## Original
The unconverted module and its documentation: [`modules/frosty.php`](../../modules/frosty.php),
[`docs/modules/frosty.md`](../../docs/modules/frosty.md).
