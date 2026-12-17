# Goblin Hotel

`goblinhotel.php` · **Category:** Village · **Version:** 2.0 · **Author:** Shannon Brown

**Conversion status:** 🚧 Converted - Not Tested (Resurrection Enhanced)

## What it does
A Halloween bar in the village, the seasonal version of the Holiday Hotel. "The Goblin Hotel" is added to the tavern section of the village menu in the configured village. A randomly costumed bartender sells two cheap novelty drinks as long as the player is not too drunk: the Bloodbath (+20 drunkenness, hitpoints x1.07, a 10-round "Bloodbath Buzz" attack buff of x1.02) and the Corpse Cocktail (+30 drunkenness, hitpoints x1.15, a 10-round "Corpse Cocktail Buzz" buff of x1.04). Both use the shared `buzz` buff slot. A player without the gold gets a frown.

It needs the `drinks` module (1.1), which Resurrection bundles. Leave the Holiday Hotel module as it is; this one is the seasonal copy.

## Installing on Resurrection
1. Copy `goblinhotel.php` into the game's `modules/` folder.
2. Resurrection only installs modules on its bundled list. Add `'goblinhotel'` to `resurrection_bundled_modules()` and
   `'goblinhotel' => '2.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`.
   A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| price | Cost per Bloodbath drink | 5 |
| cprice | Cost per Corpse Cocktail | 10 |
| goblinhotelloc | Where the goblin hotel appears (village name) | the game's village name |

Preferences: none (it uses the `drinks` module's `drunkeness` preference).

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Added the entry guard and dropped the closing tag.
- The `location` setting type is not supported, so `goblinhotelloc` is a text setting that defaults to the village name. The `changesetting` hook still moves it when the village is renamed.
- Each drink is now a POST form with a once-only action token, because it changes gold, hitpoints, drunkenness and a buff. A page opened by address, a stale form, a double press, a forged post and a form pressed after the day rolled over change nothing and show a refusal page. After a drink a "Back to the Bar" link is offered.
- The drunkenness limit and the gold are checked again at the moment of the drink (the original checked drunkenness only on the menu page, as its doc notes).
- Drunkenness is capped at 100 after a drink, and the hitpoints are rounded to a whole number.
- Reading the `drinks` preferences and settings is cast to numbers.
- Removed the unused Ghost Town name lookup.

## Limits on Resurrection
- Hitpoints can go above the maximum, as in the original.
- Drunkenness is 0 to 100, which is why the cap was added.

## Original
The unconverted module and its documentation: [`modules/goblinhotel.php`](../../modules/goblinhotel.php),
[`docs/modules/goblinhotel.md`](../../docs/modules/goblinhotel.md).
