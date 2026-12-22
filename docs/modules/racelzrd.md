# Race - Lizardman

`classic-lotgd/racelzrd.php` · **Category:** Races · **Version:** 1.01 · **Author:** Jonathan Newton
**Requires:** None (the village needs `cities`)
**Source:** Races__racelzrd0.zip from dragonprime-reborn.ca

## Summary
A Lizardman race with a flat attack bonus and its own desert city, Xargathus.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. The module adds a playable race, but a player who picks it could never finish a new day. It writes the race to `accounts.race` through `chooserace`/`setrace`, and `resurrection_newday_validate()` (`lib/newday_daily.php`, lines 96-97 of the Resurrection v1.1.0 source) throws "Invalid bundled identity" for anything except Human, Elf, Dwarf or Troll.

## What it does
- **Race choice:** offered once the player has `mindk` dragon kills (default 0). Sets the `cities` home city and moves the player there.
- **New day:** permanent "Reptilian Strength" buff, attack modifier `1 + 4 / attack` (i.e. +4 effective attack points; PvP and training).
- **PvP:** a Lizardman defender gets +1 defense.
- **Mine:** `minedeathchance`% (default 90).
- **Character stats:** "Race: Lizardman".
- **Village (with `cities`):** curved sun-warmed streets, lizard-statue clock, "hisses" say line, navs renamed "Reptile Lands", "Slaying Fields", "Storage Houses", "The Flickering Tongue"; chat section `village-Lizardman`; standard travel links.
- Install moves old `village-Xargathus` commentary to `village-Lizardman`. Uninstall moves residents to the capital and resets Lizardmen to "unknown".

## Settings
| Setting | Description | Default |
|---|---|---|
| villagename | Name for the lizardman village | Xargathus |
| minedeathchance | Chance for Lizardmen to die in the mine (0-100) | 90 |
| mindk | Dragon kills needed before the race is available | 0 |

## Player preferences
None.

## Hooks
- `chooserace`, `setrace` — selection and home city.
- `newday` — attack buff.
- `pvpadjust` — +1 defense for defenders.
- `charstats`, `raceminedeath`, `racenames`.
- `villagetext`, `travel`, `validlocation`, `validforestloc`, `moderate`, `changesetting` — the village.

## Database & files
No tables. Install updates `commentary`.

## Notes
- The buff reads `$session['user']['reptilian strength']`, a field that does not exist, so the bonus is always the minimum of 3 (+1), never anything more.
- The race-selection text hard-codes "Xargathus" instead of using the setting.
- `changesetting` reacts to any module's `villagename` change. Village names are unescaped in SQL and unencoded in travel URLs; most texts have no translation schema.
