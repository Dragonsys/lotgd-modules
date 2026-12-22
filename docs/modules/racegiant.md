# Race - Giant

`classic-lotgd/racegiant.php` · **Category:** Races · **Version:** 1.0 · **Author:** Nevhiliel
**Requires:** None (the village needs `cities`)
**Source:** Races__racegiant.zip from dragonprime-reborn.ca

## Summary
A player race of Giants with extra hit points and attack that grows with level, plus their own village (Elbaf by default) when `cities` is active. Giants die in the mine very often by default.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. The module adds a playable race, but a player who picks it could never finish a new day. It writes the race to `accounts.race` through `chooserace`/`setrace`, and `resurrection_newday_validate()` (`lib/newday_daily.php`, lines 96-97 of the Resurrection v1.1.0 source) throws "Invalid bundled identity" for anything except Human, Elf, Dwarf or Troll.

## What it does
- **Race choice:** always offered on the race selection page. Choosing it sets the `cities` home city to the giant village; brand-new characters start there and become the village's "newest" resident.
- **Buff:** each new day a permanent "Giantish Endurance" buff gives +10 max hit points (works in PvP and training).
- **Attack:** +1 attack plus 1 per 5 levels (`adjuststats`), and the same bonus to a Giant defender in PvP (`pvpadjust`).
- **Mine:** `minedeathchance`% chance to die in the mine (default 85).
- **Village (with `cities`):** custom description, clock/calendar text, "mumbles" say line, renamed navs ("Village Gates", "Fight your Friend", "Buy your Mace", "Big Plates", "Infos") and its own chat section `village-Giant`. Registered as a valid location, forest location and in the moderation list.
- **Travel:** "Safer Travel" from the capital, "More Dangerous Travel" from other towns; superusers with Edit Users get a direct link.
- On uninstall, players in the giant village are moved to the capital and all Giants become race "unknown".

## Settings
| Setting | Description | Default |
|---|---|---|
| villagename | Name for the giant village | Elbaf |
| minedeathchance | Chance for Giants to die in the mine (0-100) | 85 |

## Player preferences
None.

## Hooks
- `chooserace`, `setrace` — race selection and home city.
- `newday` — fixes home city, applies the hit-point buff.
- `adjuststats`, `pvpadjust` — level-based attack bonus.
- `raceminedeath` — mine death chance.
- `villagetext` — giant village text and nav names.
- `travel` — travel links.
- `validlocation`, `validforestloc`, `moderate` — register the village.
- `changesetting` — moves players and home cities when the village is renamed.
- `racenames` — registers "Giant".

## Database & files
No tables. Updates `accounts` and `module_userprefs` on uninstall/rename.

## Notes
- Uninstall SQL inserts the village names without escaping (the rename code does use `addslashes`).
- The `download`/`vertextloc` URLs point to a defunct German server; the info key is misspelled `vertextloc`, so version checking does not use it anyway.
