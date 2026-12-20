# Race - Gargoyle

`classic-lotgd/racegargoyle.php` · **Category:** Races · **Version:** 1.0 · **Author:** Sneakabout
**Requires:** racedwarf (checked at install)
**Source:** Races__racegargoyle.zip from dragonprime-reborn.ca

## Summary
A slow, tough cave race living in the Dwarf village: roughly double defense and an extra PvP fight a day, but a quarter of the day's forest fights lost.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. Adds a new playable race; a player who picks it cannot get a new day. Details: Sets accounts.race to a non-bundled race via chooserace/setrace; lib/newday_daily.php:96-97 resurrection_newday_validate() throws "Invalid bundled identity" for any race other than Human/Elf/Dwarf/Troll. (File paths are in the Resurrection v1.1.0 source.)

## What it does
- **Install:** refuses unless `racedwarf` is installed.
- **Race choice:** offered with at least `mindk` dragon kills (default 1). With `cities`, home city and location become the Dwarf village (capital if inactive).
- **New day:**
  - Permanent buff "Gargoyle's Hide" (PvP and training): `defmod` = 2 + (1+floor(level/5))/defense, i.e. about double defense.
  - Loses 25% of the forest fights the player has at that point in the new-day processing.
  - +1 PvP fight.
- **PvP:** when attacked, +2+floor(level/5) defense.
- **Mine:** `minedeathchance`% (90), with a save message.

## Settings
| Setting | Description | Default |
|---|---|---|
| minedeathchance | Percent chance for Gargoyles to die in the mine | 90 |
| mindk | Dragon kills needed | 1 |

## Player preferences
None.

## Hooks
- `chooserace`, `setrace` — offer and home city.
- `newday` — defense buff, turn loss, extra PvP fight.
- `pvpadjust` — defense bonus when attacked.
- `raceminedeath` — mine death chance.
- `charstats` — shows the race.

## Database & files
None. Uninstall resets Gargoyles to unknown race.

## Notes
- The extra PvP fight is meant to be skipped when spirits are −6 (resurrection), but the code checks a misspelled field `spirite`, so it is always given.
- The buff starts at 2 rather than 1, so it is much stronger than the usual race bonus.
- Not registered for `racenames`.
