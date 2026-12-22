# Race - Water Elf

`classic-lotgd/raceWaterElf.php` · **Category:** Races · **Version:** 1.0 · **Author:** Admin Prince Setain Lornona Arthia (built with Lonny Luberts' Module Builder)
**Requires:** `raceElf` (the core elf race) must be installed (install refuses otherwise)
**Source:** Races__raceWaterElf.zip from dragonprime-reborn.ca

## Summary
An elf sub-race living in the elf city with a strong defence bonus and a small gem bonus, at the cost of less gold and slightly more damage taken. Built from the same Module Builder template as `raceslug`, including its broken race-choice text.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. The module adds a playable race, but a player who picks it could never finish a new day. It writes the race to `accounts.race` through `chooserace`/`setrace`, and `resurrection_newday_validate()` (`lib/newday_daily.php`, lines 96-97 of the Resurrection v1.1.0 source) throws "Invalid bundled identity" for anything except Human, Elf, Dwarf or Troll.

## What it does
- Offered on the race choice screen to players with at least `mindk` dragon kills (default 0). Home city is the elf village; new characters start there.
- **Combat buff "Water Shield"** (every new day, permanent, PvP and training): defence +≈4+floor(level/5); enemies deal ×1.05 damage.
- **Gems:** on forest wins below level 15, `goldgemchance`% (default 5) chance of a gem with `goldgemmessage`.
- **Gold:** creature gold reduced by `goldloss`% (default 15).
- **PvP:** a Water Elf defender gets +4+floor(level/5) defence; `adjuststats` gives +2+floor(level/5) defence and −5% max HP.
- **Mine:** `minedeathchance`% (default 40).
- Character stats show Race; registers "Water Elf" with `racenames`. Uninstall resets the race.

## Settings
| Setting | Description | Default |
|---|---|---|
| minedeathchance | Percent chance for Water Elfs to die in the mine | 40 |
| goldgemchance | Percent chance to find a gem on battle victory | 5 |
| goldgemmessage | Message when finding a gem | `&Your Water Elf senses tingle, and you notice a `%gem`&! |
| goldloss | How much less gold (%) Water Elfs find | 15 |
| mindk | DKs needed before the race is available | 0 |

## Player preferences
None.

## Hooks
- `chooserace`, `setrace` — race option and home city.
- `newday` — defence buff.
- `battle-victory` — gem chance.
- `creatureencounter` — gold reduction.
- `pvpadjust`, `adjuststats` — defender bonuses.
- `charstats` — Race line.
- `raceminedeath` — mine death chance.
- `racenames` — registers the race.

## Database & files
None. Uninstall resets `accounts.race`.

## Notes
- The race choice text is `output("In the city of %s, your race of Water Elfs, ", true)` with no city argument, so it prints a garbled, unfinished sentence (only the nav link works).
- Refers to the elf module as `raceElf`; the core file is `raceelf`. This only works because MySQL compares module names case-insensitively.
- The gem find is not debuglogged (line commented out). The race name contains a space, which ends up in the `setrace` URL unencoded.
