# Race - Robot

`classic-lotgd/racerobot.php` · **Category:** Races · **Version:** 1.0.1 · **Author:** Dan Hall, based on the Humans race by Eric Stevens
**Requires:** None (the village needs `cities`)
**Source:** improbable_races.zip from dragonprime-reborn.ca

## Summary
An "Improbable Island" Robot race: more attack, much less defense, per-round self-repair, switchable over/underclock modes and a daily OverDrive, but no access to the healer. Its village is a scrapyard, "Cyber City 404". The file does not parse on PHP 8, and on install it clears every player's specialty once.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. The module adds a playable race, but a player who picks it could never finish a new day. It writes the race to `accounts.race` through `chooserace`/`setrace`, and `resurrection_newday_validate()` (`lib/newday_daily.php`, lines 96-97 of the Resurrection v1.1.0 source) throws "Invalid bundled identity" for anything except Human, Elf, Dwarf or Troll.

## What it does
- **Race choice:** offered once the player has `mindk` dragon kills (default 5). Sets the `cities` home city; brand-new characters are moved there.
- **New day:** +`bonus` forest fights (default 0); four permanent buffs: "Lightweight Frame" defense ×0.6, "Fists of Steel" attack ×1.25, "Auto-Repair Subroutine" regen ceil(level/3) HP per round, "Cold" temporary charm -floor(charm×0.8). Re-arms the specialty reset, power modes and OverDrive.
- **Specialty reset:** at each new day (`newday-intercept`) a robot's specialty is cleared so they can pick a new one ("firmware reconfiguration").
- **Power Configuration** (fight navs): Overclock (attack ×1.5, no regen), Underclock (attack ×0.8, regen = level), Reset to normal. **Engage OverDrive** once per day: attack ×1.5 and regen = level for 5 rounds.
- **Travel:** +5 travels per day.
- **Healer:** the forest and village healer links (and `bloodbank`) are blocked for Robots.
- **Mine:** `minedeathchance`% (default 90).
- **Village (with `cities`):** scrapyard text, chat section `village-Robot`, stables unblocked and named "Mike's Chop Shop", standard travel links.
- Uninstall moves residents to the capital and resets Robots to "unknown".

## Settings
| Setting | Description | Default |
|---|---|---|
| villagename | Name for the robot village | Cyber City 404 |
| minedeathchance | Chance for Robots to die in the mine (0-100) | 90 |
| bonus | Extra forest fights for robots (1-3) | 0 |
| mindk | Dragon kills needed before the race is available | 5 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| skill | Points in Robot Talents (unused) | 0 |
| uses | Uses of Robot Talents (set to 4, never spent) | 0 |
| reset | Reset specialty at next new day | 1 |
| status | Clock mode: 1 under, 2 normal, 3 over | 0 |
| overdrive | OverDrive available | 0 |

## Hooks
- `chooserace`, `setrace` — selection and home city.
- `newday-intercept` — specialty reset.
- `newday` — turns, buffs, power state.
- `fightnav-specialties`, `apply-specialties` — power modes and OverDrive.
- `count-travels` — +5 travel.
- `forest`, `village` — block healer links.
- `raceminedeath`, `racenames`.
- `villagetext`, `travel`, `validlocation`, `validforestloc`, `moderate`, `changesetting` — the village.
- `stabletext`, `stablelocs` — registered but not handled.

## Database & files
No tables.

## Notes
- **PHP 8:** line 140 has an unparenthesized nested ternary (`$bonus==1?$one:$bonus==2?$two:$three`), a compile error on PHP 8; the module cannot load.
- **Side effect:** the `reset` pref defaults to 1 and `newday-intercept` does not check the race, so after install every player (not just Robots) has their specialty wiped at their next new day.
- Power mode switching never spends `uses` (`$dec` is unused), so modes can be switched any number of times per fight.
- The fight links use an undefined `$spec` (`skill=` empty), matching only because `'' == null`.
- The new-day message says "%s extra" with the word for 3 when `bonus` is 0.
