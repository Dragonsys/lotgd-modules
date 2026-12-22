# Race - Mutant

`classic-lotgd/racemutant.php` · **Category:** Races · **Version:** 1.0 · **Author:** Dan Hall, based on the Humans race by Eric Stevens
**Requires:** None (the village needs `cities`)
**Source:** improbable_races.zip from dragonprime-reborn.ca

## Summary
An "Improbable Island" mutant race: +20% attack and defense and a life-draining "Noodly Appendage" power, at the cost of charm and graveyard favor. Its village is "Pleasantville".

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. New day would fail for anyone who picked this race. `racemutant` adds the race by setting `accounts.race` through `chooserace`/`setrace`, but Resurrection only accepts Human, Elf, Dwarf and Troll: `resurrection_newday_validate()` throws "Invalid bundled identity" for the rest (`lib/newday_daily.php:96-97`, Resurrection v1.1.0 source).

## What it does
- **Race choice:** offered once the player has `mindk` dragon kills (default 5). Sets the `cities` home city; brand-new characters are moved there.
- **New day:** four permanent buffs: "Leathery Hide" defense ×1.2, "Combat Skills" attack ×1.2, "Easily Confused" (no effect), "Hideous" temporary charm -floor(charm/2). Noodly Appendage uses reset to 3.
- **Noodly Appendage** (fight nav while uses remain): 50% lifetap for 3 rounds; one use each.
- **Graveyard:** after a victory while dead, loses favor = creature exp × `favormod`.
- **Mine:** `minedeathchance`% (default 90).
- **Village (with `cities`):** slime-covered, mirrorless town text; chat section `village-Mutant`; stables unblocked and named "Mike's Chop Shop"; standard travel links.
- Uninstall moves residents to the capital and resets Mutants to "unknown".

## Settings
| Setting | Description | Default |
|---|---|---|
| villagename | Name for the mutant village | Pleasantville |
| minedeathchance | Chance to die in the mine (0-100) | 90 |
| mindk | Dragon kills needed before the race is available | 5 |
| favormod | Favor lost per grave fight (× creature exp) | 0.3 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| skill | Points in Noodly Appendage (unused) | 0 |
| uses | Remaining uses of Noodly Appendage | 0 |

## Hooks
- `chooserace`, `setrace` — selection and home city.
- `newday` — buffs and use reset.
- `battle-victory` — graveyard favor loss.
- `fightnav-specialties`, `apply-specialties` — Noodly Appendage.
- `raceminedeath`, `racenames`.
- `villagetext`, `travel`, `validlocation`, `validforestloc`, `moderate`, `changesetting` — the village.
- `stablelocs`, `village`, `forest`, `count-travels` — registered but not handled.

## Database & files
No tables.

## Notes
- The advertised -20% gold and experience (`creatureencounter`) never applies: that hook is not registered.
- Favor loss can push `deathpower` below zero.
- The power link uses an undefined `$spec` (`skill=` empty), matching only because `'' == null`.
