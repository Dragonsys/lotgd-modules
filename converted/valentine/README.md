# Valentine

`valentine.php` · **Category:** Forest Specials · **Version:** 2.0 · **Author:** Oliver Brendel

**Conversion status:** 🚧 Converted - Not Tested (Resurrection Enhanced)

## What it does
A Valentine's Day random event in the forest and the village. A figure in a red cloak asks the player to be their valentine. Saying yes reveals a beautiful man or woman with random hair and eyes, and the two spend the day together. On the next new day the player finds a thank-you note with 1 to 5 gems in it. Saying no does nothing.

## Installing on Resurrection
1. Copy `valentine.php` into the game's `modules/` folder.
2. Resurrection only installs modules on its bundled list. Add `'valentine'` to `resurrection_bundled_modules()` and
   `'valentine' => '2.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`.
   A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| valentineday | Day the valentine appears (month-day, such as `2-14`) | 2-14 |

Preference: `valentine` (gift pending, 0; set to 1 after saying yes).

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Added the entry guard and dropped the closing tag.
- The event now appears only on the day in the new `valentineday` setting (default February 14). The original ran all year with a chance of 100. A setting that is not a month and a day never matches, which switches the event off. A player who already said yes that day gets no second event.
- The chance was worked out by a function on every draw, which Resurrection refuses. The event is registered with a plain chance of 100 and a `collect-events` hook sets it to 0 outside the day, in the same way the game normalises event chances. An event whose chance the administrator set to 0 stays off.
- The Shinobi Legends colour codes (`y`, `x`, `g`, `l` and `~` style) are replaced with standard LoGD ones, so the hair and eye colours and the narrator text show on a normal server.
- The `sexuality` preference does not exist in Resurrection. The module reads it when the account has one, and otherwise uses the opposite of the player's sex, as the game's partner does.
- Gems are cast to an integer when added.

## Limits on Resurrection
- The date check uses the server's date, not the game's date.
- The yes and no choices are GET links, as the game's own random events use.

## Original
The unconverted module and its documentation: [`modules/valentine.php`](../../modules/valentine.php),
[`docs/modules/valentine.md`](../../docs/modules/valentine.md).
