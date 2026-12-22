# Race - Goddess

`classic-lotgd/racegoddess.php` · **Category:** Races · **Version:** 1.1 · **Author:** Kyle Spence based on Chris Vorndran(Sichae) imp
**Requires:** `raceelf` must be installed (install refuses otherwise)
**Source:** godandgoddess race.zip from dragonprime-reborn.ca

## Summary
Intended as the female-only counterpart of `racegod` (+30% attack, high DK requirement). Because of a copy-paste bug its selection link sets the race "God", so the Goddess race itself can never be chosen.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. Picking this race would lock a player out of the new day. `chooserace`/`setrace` store a race that is not one of the four bundled ones in `accounts.race`, and `resurrection_newday_validate()` (`lib/newday_daily.php:96-97` in the Resurrection v1.1.0 source) throws "Invalid bundled identity" for every race but Human, Elf, Dwarf and Troll.

## What it does
- **Race choice:** shown to non-male characters with at least `mindk` dragon kills (default 100). The text, nav label and link are the God ones: `newday.php?setrace=God`.
- If the player somehow had race "Goddess": the setrace code would set the Elf village as home city, the new-day hook gives a permanent "Goddess wishes" buff (attack ×1.3, PvP and training), mine death chance is `minedeathchance`% (default 25), and charstats shows the race.
- Uninstall resets Goddesses to "unknown".

## Settings
| Setting | Description | Default |
|---|---|---|
| minedeathchance | Chance for Goddess to die in the mine (0-100) | 25 |
| divide | Attack is divided by this value to give buff | 2 |
| mindk | Dragon kills needed before the race is available | 100 |

## Player preferences
None.

## Hooks
- `chooserace`, `setrace` — selection (broken, see Notes) and home city.
- `newday` — home-city check and attack buff.
- `charstats` — race line.
- `raceminedeath` — mine death chance.
- `racenames` — registers "Goddess".

## Database & files
No tables. Uninstall updates `accounts`.

## Notes
- **Bug:** `chooserace` links to `setrace=God`. A female player choosing it becomes a "God"; if `racegod` is not installed, no module handles that race at all (no buff, no setrace text). To fix, the link and nav should use `$race`.
- Same issues as `racegod`: `divide` is unused, the daily city check resets home city to the capital, uninstall reads a nonexistent `villagename` setting, and the install error message still says "The Imp".
