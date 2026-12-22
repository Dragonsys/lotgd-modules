# Race - Slug

`classic-lotgd/raceslug.php` · **Category:** Races · **Version:** 1.01 · **Author:** Lonny Luberts
**Requires:** `racehuman` must be installed (install refuses otherwise)
**Source:** Races__raceslug0.zip from dragonprime-reborn.ca

## Summary
A joke player race that lives in the human city. Slugs regenerate a little health each round and sometimes find extra gold, but take slightly more damage. The race selection text is broken.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. The module adds a playable race, but a player who picks it could never finish a new day. It writes the race to `accounts.race` through `chooserace`/`setrace`, and `resurrection_newday_validate()` (`lib/newday_daily.php`, lines 96-97 of the Resurrection v1.1.0 source) throws "Invalid bundled identity" for anything except Human, Elf, Dwarf or Troll.

## What it does
- Offered on the race choice screen to players with at least `mindk` dragon kills (default 0). Home city is the `racehuman` village; new characters with `cities` start there.
- **Combat buff "Slug Healing"** (every new day, permanent, PvP and training): regenerates about 1 HP per round (formula 1 + (2+floor(level/5))/defence); enemies deal ×1.05 damage.
- **Extra gold:** on forest victories below level 15, `goldgemchance`% (default 5) chance of 1–100 extra gold with `goldgemmessage`.
- **PvP defence:** a Slug's defence is raised by 2+floor(level/5) when attacked.
- **Mine:** `minedeathchance`% (default 40) chance to die.
- Character stats show the Race line.

## Settings
| Setting | Description | Default |
|---|---|---|
| minedeathchance | Percent chance for Slugs to die in the mine | 40 |
| goldgemchance | Percent chance to find extra gold on battle victory | 5 |
| goldgemmessage | Message when finding gold | `&Your Slug senses tingle, and you notice a bag of gold`&! |
| mindk | DKs needed before the race is available | 0 |

## Player preferences
None.

## Hooks
- `chooserace`, `setrace` — race option and home city.
- `newday` — regen buff, home city.
- `charstats` — Race line.
- `raceminedeath` — mine death chance.
- `battle-victory` — extra gold chance.
- `creatureencounter` — intended gold reduction (no effect, see Notes).
- `pvpadjust` — defender defence bonus.
- `adjuststats` — empty handler.
- `racenames` — registers "Slug".

## Database & files
None. Uninstall resets `accounts.race`.

## Notes
- The race choice text is `output("In the city of %s, your race of Slugs, ", true)` — the city is never passed, so it prints a garbled, unfinished sentence with no clickable link (only the nav link works).
- `creatureencounter` reads a `goldloss` setting that does not exist, so the multiplier is 1 and gold is unchanged.
- The extra gold is not debuglogged (line commented out).
