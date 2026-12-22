# Race - Greedy Samurai

`classic-lotgd/racegreedy_samurai.php` · **Category:** RPGSL · **Version:** 1.0 · **Author:** RPGSL
**Requires:** None (lives in the `racehuman` village if that is active)
**Source:** Races__racegreedy_samurai.zip from dragonprime-reborn.ca

## Summary
A gold-and-gem-hungry variant of the Samurai race (`racesamu`): extra creature gold, a chance at gems in forest fights, and a defense buff that also makes enemies hit much harder. The DK requirement is high by default.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. Picking this race would lock a player out of the new day. `chooserace`/`setrace` store a race that is not one of the four bundled ones in `accounts.race`, and `resurrection_newday_validate()` (`lib/newday_daily.php:96-97` in the Resurrection v1.1.0 source) throws "Invalid bundled identity" for every race but Human, Elf, Dwarf and Troll.

## What it does
- **Race choice:** offered once the player has `mindk` dragon kills (default 20). Home city is the Human village (`racehuman`) or the capital; brand-new characters are moved there.
- **New day:** "Samurai Chi" buff for 150 rounds: defense bonus of `2 + floor(level/5)` points, but enemy damage ×1.6 (PvP and training).
- **Forest fights:** creature gold +`goldgain`% (default 25%). On victory at level 15 or below, `gemchance`% (default 10) chance to find a gem plus 50 gold, with `gemmessage`.
- **PvP:** a Greedy Samurai defender gets +`2 + floor(level/5)` defense and 10% less health.
- **Mine:** `minedeathchance`% (default 75) chance to die, with a custom escape message.
- **Character stats:** "Race: Greedy Samurai".
- Uninstall resets the race to "unknown".

## Settings
| Setting | Description | Default |
|---|---|---|
| minedeathchance | Percent chance to die in the mine | 75 |
| gemchance | Percent chance to find a gem on battle victory (1-100) | 10 |
| gemmessage | Message shown when finding a gem | `3The Samurai see's a `%gem`&! |
| mindk | Dragon kills needed before the race is available | 20 |
| goldgain | Extra creature gold in percent | 25 |

## Player preferences
None.

## Hooks
- `chooserace`, `setrace` — selection and home city.
- `newday` — buff.
- `creatureencounter` — extra gold.
- `battle-victory` — gem/gold find.
- `pvpadjust` — defender adjustments.
- `charstats` — race line.
- `raceminedeath` — mine death chance.
- `racenames` — registers "Greedy Samurai".

## Database & files
No tables. `modules/racegreedy_samurai/readme.txt` has generic install steps.

## Notes
- The clickable text on the race page links to `setrace=Samurai` (copied from `racesamu`); only the nav link sets "Greedy Samurai". Without `racesamu` the text link is not an allowed nav.
- The race name has a space and is used unencoded in the nav URL.
- `racegreedy_samurai_checkcity()` checks for race "Samurai" instead of "Greedy Samurai", so it never fixes this race's home city.
