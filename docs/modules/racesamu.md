# Race - Samurai

`classic-lotgd/racesamu.php` · **Category:** Races · **Version:** 1.0 · **Author:** Harry Balzitch
**Requires:** None (lives in the `racehuman` village if that is active)
**Source:** Races__racesamu.zip from dragonprime-reborn.ca

## Summary
A Samurai race living in the Human village, with a defense buff, frequent gem finds that also raise attack permanently, and almost no mine deaths. A missing setting makes Samurai earn ten times normal creature gold, so it is badly unbalanced as shipped.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. `racesamu` is a new playable race, and Resurrection refuses to start a new day for anyone who has chosen it. The module sets `accounts.race` via `chooserace`/`setrace` to a race outside the bundled set, and `resurrection_newday_validate()` throws "Invalid bundled identity" at `lib/newday_daily.php:96-97` (Resurrection v1.1.0 source) unless the race is Human, Elf, Dwarf or Troll.

## What it does
- **Race choice:** offered once the player has `mindk` dragon kills (default 0). Home city is the Human village (`racehuman`) or the capital; brand-new characters are moved there.
- **New day:** "Samurai Tanto" buff for 200 rounds: `+3 + floor(level/5)` defense, but enemy damage ×1.4 (PvP and training).
- **Forest fights:** creature gold is multiplied by `(100 - goldloss) / 10`; `goldloss` is not a setting, so this is ×10.
- **Forest victories:** at level 15 or below, `gemchance`% (default 10) chance to get +5 gems, +100 gold, +1 permanent attack and +25 HP.
- **PvP:** a Samurai defender gets `+2 + floor(level/5)` defense and 20% less health.
- **Mine:** `minedeathchance`% (default 1, range 0-10), with a custom escape message.
- **Character stats:** "Race: Samurai".
- Uninstall resets Samurai to "unknown".

## Settings
| Setting | Description | Default |
|---|---|---|
| minedeathchance | Percent chance to die in the mine (0-10) | 1 |
| gemchance | Percent chance to find a gem on battle victory (range 20-100) | 10 |
| gemmessage | Message shown when finding a gem | `3The Samurai see's a `%gem`&! |
| mindk | Dragon kills needed before the race is available | 0 |

## Player preferences
None.

## Hooks
- `chooserace`, `setrace` — selection and home city.
- `newday` — defense buff.
- `creatureencounter` — gold multiplier.
- `battle-victory` — gem/gold/attack/HP reward.
- `pvpadjust` — defender adjustments.
- `charstats`, `raceminedeath`, `racenames`.

## Database & files
No tables.

## Notes
- **Bug:** `goldloss` is read but never declared, and the divisor is 10 instead of 100, giving ×10 creature gold.
- The gem reward permanently increases attack each time (until the next dragon kill), which stacks quickly.
- The `gemchance` range (20-100) excludes its own default of 10.
- `racegreedy_samurai` copies this module and its race-page text links to this race.
