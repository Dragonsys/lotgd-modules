# Race - Sandeman

`classic-lotgd/racesandeman.php` · **Category:** Races · **Version:** 1.0 · **Author:** Coding by Silverfox, Sandeman Race created by Ann Wilson
**Requires:** `racehuman` must be installed (install refuses otherwise)
**Source:** Races__racesandeman0.zip from dragonprime-reborn.ca

## Summary
A nomadic warrior race living in the Human village (based on the core Felyne race): attack and defense bonuses, occasional gems, less gold.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. Adds a new playable race; a player who picks it cannot get a new day. Details: Sets accounts.race to a non-bundled race via chooserace/setrace; lib/newday_daily.php:96-97 resurrection_newday_validate() throws "Invalid bundled identity" for any race other than Human/Elf/Dwarf/Troll. (File paths are in the Resurrection v1.1.0 source.)

## What it does
- **Race choice:** offered once the player has `mindk` dragon kills (default 0). Home city is the Human village (`racehuman`) or the capital; brand-new characters are moved there.
- **New day:** permanent "Warrior Ability" buff: `+2 + floor(level/5)` defense, a similar attack bonus, and enemy damage ×1.05 (PvP and training).
- **Forest fights:** creature gold reduced by `goldloss`% (default 15). Below level 15, `gemchance`% (default 5) chance to find a gem on forest victories.
- **PvP:** a Sandeman defender gets `+2 + floor(level/5)` defense and 5% less health.
- **Mine:** `minedeathchance`% (default 40), with a custom escape message.
- **Character stats:** "Race: Sandeman".
- Uninstall resets Sandemans to "unknown".

## Settings
| Setting | Description | Default |
|---|---|---|
| minedeathchance | Percent chance to die in the mine | 40 |
| gemchance | Percent chance to find a gem on battle victory | 5 |
| gemmessage | Message shown when finding a gem | `&Ever alert, you notice a `%gem`&! |
| goldloss | Percent less gold found | 15 |
| mindk | Dragon kills needed before the race is available | 0 |

## Player preferences
None.

## Hooks
- `chooserace`, `setrace` — selection and home city.
- `newday` — attack/defense buff.
- `creatureencounter` — gold reduction.
- `battle-victory` — gem find.
- `pvpadjust` — defender bonus.
- `charstats`, `raceminedeath`, `racenames`.

## Database & files
No tables.

## Notes
- The attack modifier divides by `<defense>` instead of `<attack>`, so the attack bonus scales with the attack/defense ratio rather than being a flat +2+level/5.
