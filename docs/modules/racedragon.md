# Race - Green Dragon

`classic-lotgd/racedragon.php` · **Category:** Races · **Version:** 2.0 · **Author:** Adam Churchill
**Requires:** racehuman 1.0, specialtygreendragon 1.0 (not publicly released)
**Source:** Races__racegreendragon.zip from dragonprime-reborn.ca

## Summary
Lets players be a young Green Dragon after a few dragon kills: a fire-breath minion and a defense bonus, living in the Human village. It requires the `specialtygreendragon` module, and the setrace code wipes the player's specialty.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. The race it adds cannot be played here: once a player picks it, the new day stops working. The module puts a non-bundled race into `accounts.race` through `chooserace`/`setrace`, and the check at `lib/newday_daily.php:96-97` in the Resurrection v1.1.0 source (`resurrection_newday_validate()`) throws "Invalid bundled identity" for any race other than Human, Elf, Dwarf or Troll.

## What it does
- **Race choice:** offered with at least `mindk` dragon kills (default 3). New characters (DK 0, age 0) get the Human village (capital if `racehuman` is inactive) as home city.
- **Combat buff "Green Dragon's Flame"** (each new day, permanent, PvP and training): a fire-breath minion hitting for 0 to 3+ceil(level/2) per round, and defense +2+floor(level/3).
- **When attacked in PvP:** the attacker faces the dragon's fire breath (temporary buff, stripped after PvP) and the defender gets +2+floor(level/3) defense; `adjuststats` shows the same.
- **Mine:** `minedeathchance`% (default 100) death chance; a "you are the Green Dragon" save message is set but never seen at 100%.

## Settings
| Setting | Description | Default |
|---|---|---|
| minedeathchance | Percent chance to die in the mine (label says Storm Giant) | 100 |
| mindk | Dragon kills needed | 3 |

## Player preferences
None.

## Hooks
- `chooserace`, `setrace` — offer and (new-player) home city.
- `newday` — fire minion and defense buff.
- `pvpadjust`, `adjuststats`, `battle-victory`, `battle-defeat` — PvP fire breath and defense.
- `raceminedeath` — mine death chance.
- `racenames` — registers the race.
- `pointsdesc`, `lodge` — registered but no handler code.

## Database & files
None. Uninstall resets race "Green Dragon" to unknown.

## Notes
- **Specialty wipe:** `setrace` contains `if ($session['user']['specialty'] = $setspecialtygreendragon);` (and a second similar line) — an assignment of an undefined variable, so picking this race clears the player's specialty.
- `specialtygreendragon` was never publicly released, but a copy (`modules/specialtygreendragon.php`) is in this repository; this module does not actually call anything from it.
- The race is stored as "Green dragon" (lowercase d) but uninstall and `checkcity` use "Green Dragon"; `checkcity` does nothing anyway.
- The chooserace text is concatenated with `. true`, printing a stray "1", and has no clickable link.
- No `charstats` hook, so the race is not shown in the stats panel by this module.
