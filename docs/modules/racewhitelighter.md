# Race - Whitelighter

`classic-lotgd/racewhitelighter.php` · **Category:** Races · **Version:** 1.0 · **Author:** Justin (Diego) Holland (built with Lonny Luberts' Module Builder)
**Requires:** `racehuman` must be installed (install refuses otherwise)
**Source:** Races__racewhitelighter.zip from dragonprime-reborn.ca

## Summary
A "guardian angel" race (from the TV show Charmed) living in the human city. Whitelighters regenerate a little health each combat round, get a gem bonus and a large PvP defence bonus, but find less gold and take slightly more damage.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. Picking this race would lock a player out of the new day. `chooserace`/`setrace` store a race that is not one of the four bundled ones in `accounts.race`, and `resurrection_newday_validate()` (`lib/newday_daily.php:96-97` in the Resurrection v1.1.0 source) throws "Invalid bundled identity" for every race but Human, Elf, Dwarf and Troll.

## What it does
- Offered on the race choice screen to players with at least `mindk` dragon kills (default 0). Home city is the `racehuman` village; new characters start there.
- **Combat buff "Healing Touch"** (every new day, permanent, PvP and training): regenerates about 1 HP per round (formula 1 + (5+floor(level/5))/defence); enemies deal ×1.05 damage.
- **Gems:** on forest wins below level 15, `goldgemchance`% (default 5) chance of a gem.
- **Gold:** creature gold reduced by `goldloss`% (default 15).
- **PvP:** a Whitelighter defender gets +5+floor(level/5) defence.
- **Mine:** `minedeathchance`% (default 40).
- Character stats show Race; registers "Whitelighter" with `racenames`. Uninstall resets the race.

## Settings
| Setting | Description | Default |
|---|---|---|
| minedeathchance | Percent chance for Whitelighters to die in the mine | 40 |
| goldgemchance | Percent chance to find a gem on battle victory | 5 |
| goldgemmessage | Message when finding a gem | `&Your Whitelighter senses tingle, and you notice a `%gem`&! |
| goldloss | How much less gold (%) Whitelighters find | 15 |
| mindk | DKs needed before the race is available | 0 |

## Player preferences
None.

## Hooks
- `chooserace`, `setrace` — race option and home city.
- `newday` — regen buff.
- `battle-victory` — gem chance.
- `creatureencounter` — gold reduction.
- `pvpadjust` — defender defence bonus.
- `adjuststats` — empty handler.
- `charstats` — Race line.
- `raceminedeath` — mine death chance.
- `racenames` — registers the race.

## Database & files
None. Uninstall resets `accounts.race`.

## Notes
- The race choice text hard-codes the city "Romar" (not the actual human village name) and has no clickable link; only the nav link works.
- The regen formula was copied from a defence-modifier template, so the healing is about 1 HP per round regardless of level.
- Gem finds are not debuglogged (line commented out).
