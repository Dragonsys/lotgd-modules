# Race - Halfling

`classic-lotgd/racehalfling.php` · **Category:** Races · **Version:** 1.13 · **Author:** Sneakabout, altered by Enderandrew
**Requires:** racegnome 1.31
**Source:** Races__racehalfling.zip from dragonprime-reborn.ca

## Summary
A sneaky Halfling race meant to live in the Gnome village: +30% creature gold, a defense buff, thief specialty, and fewer PvP fights. A bug sets the player's location and home city to an empty value on race selection.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. The race it adds cannot be played here: once a player picks it, the new day stops working. The module puts a non-bundled race into `accounts.race` through `chooserace`/`setrace`, and the check at `lib/newday_daily.php:96-97` in the Resurrection v1.1.0 source (`resurrection_newday_validate()`) throws "Invalid bundled identity" for any race other than Human, Elf, Dwarf or Troll.

## What it does
- **Race choice:** offered once the player has `mindk` dragon kills (default 7) and `cost` unspent donation points (checked, not spent).
- **Setrace:** sets specialty to 3 (Thieving Skills in core), lowers max hit points by 20/15/10 if above 200/150/100, and (with `cities`) sets home city and location.
- **New day:** permanent "Halfling's Size" buff with `+1 + floor(level/5)` defense (PvP and training). Unless spirits are -6, the player loses one PvP fight for the day.
- **Forest fights:** creature gold ×1.3.
- **Training victory:** gains one specialty level ("Halfling's Handbook").
- **Mine:** `minedeathchance`% (default 80) chance to die, with a custom escape message.
- **Character stats:** "Race: Halfling". **Lodge points list:** shows the DK/donation requirement when set.
- Uninstall resets Halflings to "unknown".

## Settings
| Setting | Description | Default |
|---|---|---|
| minedeathchance | Percent chance to die in the mine | 80 |
| mindk | Dragon kills needed before the race is available | 7 |
| cost | Donation points needed before the race is available | 0 |

## Player preferences
None.

## Hooks
- `chooserace`, `setrace` — selection, specialty, HP reduction, home city.
- `newday` — buff and PvP fight penalty.
- `creatureencounter` — gold bonus.
- `training-victory` — extra specialty level.
- `pvpadjust` — intended defender defense bonus.
- `charstats`, `pointsdesc`, `raceminedeath`.

## Database & files
No tables. `modules/racehalfling/readme.txt` is the original readme.

## Notes
- **Bug:** the hook overwrites the Gnome city with `get_module_setting("villagename")` from this module, which has no such setting. `setrace` therefore sets home city and `location` to an empty string, and the race text shows no city name. The daily city check later fixes the home city, but not the location.
- The max-HP reduction is applied every time the race is set (each dragon kill), so it repeats.
- `pvpadjust` modifies the global `$badguy` instead of `$args`, so the PvP bonus likely has no effect.
- Same race name as `racehalf`; do not run both.
- No `racenames` hook.
