# Race - Zombie

`classic-lotgd/racezombie.php` · **Category:** Races · **Version:** 1.0 · **Author:** Dan Hall, based on the Humans race by Eric Stevens
**Requires:** None (`cities` optional for the village)
**Source:** improbable_races.zip from dragonprime-reborn.ca

## Summary
A comic Zombie race from Improbable Island, with its own village (New Pittsburgh). Zombies get more defence and less attack, half charm, fewer travels, a once-or-twice-a-day "Om Nom Nom" lifetap ability, and lose favour fighting in the graveyard. Several parts are unfinished or do not work on a standard LotGD server (see Notes).

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. `racezombie` is a new playable race, and Resurrection refuses to start a new day for anyone who has chosen it. The module sets `accounts.race` via `chooserace`/`setrace` to a race outside the bundled set, and `resurrection_newday_validate()` throws "Invalid bundled identity" at `lib/newday_daily.php:96-97` (Resurrection v1.1.0 source) unless the race is Human, Elf, Dwarf or Troll.

## What it does
- Offered on the race choice screen to players with at least `mindk` dragon kills (default 5). Home city is the zombie village; new characters start there.
- **Every new day:**
  - +`bonus` forest fights (default 0).
  - Buffs (permanent, PvP and training): "No Pain" defence ×1.2; "Clumsy" attack ×0.8; "Smelly" charm temporarily halved; "Likes the Shiny" (no effect).
  - Om Nom Nom uses reset to 2.
- **Om Nom Nom** (combat nav, while uses remain): intended to apply a buff for the rest of the fight with defence ×0.5 and lifetap 0.5 (see Notes).
- **Graveyard:** each graveyard victory while dead costs round(creature exp × `favormod`) favour.
- **Travel:** 5 fewer travels per day (`count-travels`, from `cities`).
- **Village** (`villagename`, default New Pittsburgh) with `cities`: travel links (city name URL-encoded), custom text, clock and calendar, own commentary section, stable name "Mike's Chop Shop", valid forest location.
- **Mine:** `minedeathchance`% (default 90). Registers "Zombie" with `racenames`. Uninstall moves residents to the capital and resets the race.

## Settings
| Setting | Description | Default |
|---|---|---|
| villagename | Name for the zombie village | New Pittsburgh |
| minedeathchance | Chance for zombies to die in the mine | 90 |
| bonus | Extra forest fights for zombies (1–3) | 0 |
| mindk | DKs needed before the race is available | 5 |
| favormod | Multiplier of creature exp lost as favour in graveyard fights | 0.3 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| skill | Points in Om Nom Nom (unused) | 0 |
| uses | Uses of Om Nom Nom left today | 0 |

## Hooks
- `chooserace`, `setrace` — race option and home city.
- `newday` — turns, buffs, Om Nom Nom uses.
- `battle-victory` — favour loss in the graveyard.
- `fightnav-specialties`, `apply-specialties` — Om Nom Nom.
- `count-travels` — −5 travels.
- `villagetext`, `travel`, `validlocation`, `validforestloc`, `moderate`, `changesetting` — village.
- `raceminedeath` — mine death chance.
- `racenames` — registers the race.
- `stabletext`, `stablelocs`, `village`, `forest` — registered but have no handler.

## Database & files
No tables. Updates `accounts` (location, race) and `module_userprefs` (cities homecity).

## Notes
- **Om Nom Nom is broken:** `$spec` is never defined, so the combat link has an empty `skill=` value. Core only runs `apply-specialties` for a non-empty skill, so the ability most likely does nothing.
- The `creatureencounter` handler (+20% gold) exists but the hook is never registered.
- `bonus` defaults to 0 (outside its 1–3 range); the new-day message then says "three extra jungle fights" while giving none.
- Text refers to "jungle fights" and "Requisition" from Improbable Island.
- `favormod` is declared `int` but defaults to 0.3.
- `download` is "fix this".
