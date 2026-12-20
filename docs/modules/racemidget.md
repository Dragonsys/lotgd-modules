# Race - Midget

`classic-lotgd/racemidget.php` · **Category:** Races · **Version:** 1.0 · **Author:** Dan Hall, based on the Humans race by Eric Stevens
**Requires:** None (the village needs `cities`)
**Source:** improbable_races.zip from dragonprime-reborn.ca

## Summary
A crude-humour "Improbable Island" race: strong attack and defense buffs and a once-a-day "Midget Rage", offset by fewer travels, lower charm and lost graveyard favor. Has its own squalid village, "Squat". The texts are deliberately offensive; review before enabling.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. Adds a new playable race; a player who picks it cannot get a new day. Details: Sets accounts.race to a non-bundled race via chooserace/setrace; lib/newday_daily.php:96-97 resurrection_newday_validate() throws "Invalid bundled identity" for any race other than Human/Elf/Dwarf/Troll. (File paths are in the Resurrection v1.1.0 source.)

## What it does
- **Race choice:** offered once the player has `mindk` dragon kills (default 2). Sets the `cities` home city; brand-new characters are moved there.
- **New day:** loses `bonus` forest fights (default 0; the message always says "four"). Four permanent buffs: attack ×1.3, defense ×1.3, "Money-Grubbing Bastard" (no effect), and temporary charm -floor(charm/2). Midget Rage uses reset to 1.
- **Midget Rage** (fight nav while a use remains): attack ×2 for 5 rounds.
- **Graveyard:** after a victory while dead, loses favor = creature exp × `favormod`.
- **Travel:** -10 travels per day (`count-travels`), usually leaving none.
- **Mine:** `minedeathchance`% (default 90).
- **Village (with `cities`):** run-down town text, chat section `village-Midget`, stables unblocked and named "Mike's Chop Shop", standard travel links.
- Uninstall moves residents to the capital and resets Midgets to "unknown".

## Settings
| Setting | Description | Default |
|---|---|---|
| villagename | Name for the midget village | Squat |
| minedeathchance | Chance to die in the mine (0-100) | 90 |
| bonus | Turns penalty for stubby legs (1-4) | 0 |
| mindk | Dragon kills needed before the race is available | 2 |
| favormod | Multiplier for favor lost at grave fights | 0.3 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| skill | Points in Midget Rage (unused) | 0 |
| uses | Remaining uses of Midget Rage | 0 |

## Hooks
- `chooserace`, `setrace` — selection and home city.
- `newday` — turn penalty, buffs, rage reset.
- `battle-victory` — graveyard favor loss.
- `fightnav-specialties`, `apply-specialties` — Midget Rage.
- `count-travels` — -10 travel.
- `raceminedeath`, `racenames`.
- `villagetext`, `travel`, `validlocation`, `validforestloc`, `moderate`, `changesetting` — the village.
- `stabletext`, `stablelocs`, `village`, `forest` — registered but not handled.

## Database & files
No tables.

## Notes
- The +20% gold code (`creatureencounter`) exists but that hook is never registered, so it never runs.
- Favor loss can push `deathpower` below zero.
- The new-day `output()` passes undefined `$word`, `$fight`, `$fights` (copied from `racekittymorph`); harmless warnings.
- The rage link uses an undefined `$spec` (`skill=` empty), matching only because `'' == null`.
