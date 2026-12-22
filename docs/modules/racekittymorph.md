# Race - Kittymorph

`classic-lotgd/racekittymorph.php` · **Category:** Races · **Version:** 1.0 · **Author:** Dan Hall, based on the Humans race by Eric Stevens
**Requires:** None (the village needs `cities`)
**Source:** improbable_races.zip from dragonprime-reborn.ca

## Summary
An "Improbable Island" cat-person race: more attack and charm, less defense, extra travel, bonus favor in the graveyard and a "Nude Fighting" combat power, with its own village (Kittania). The file does not parse on PHP 8.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. The module adds a playable race, but a player who picks it could never finish a new day. It writes the race to `accounts.race` through `chooserace`/`setrace`, and `resurrection_newday_validate()` (`lib/newday_daily.php`, lines 96-97 of the Resurrection v1.1.0 source) throws "Invalid bundled identity" for anything except Human, Elf, Dwarf or Troll.

## What it does
- **Race choice:** offered once the player has `mindk` dragon kills (default 5). Sets the `cities` home city; brand-new characters are moved there.
- **New day:** loses `bonus` forest fights (default 0), then four permanent buffs: "Slender" defense ×0.8, "Claws" attack ×1.2, "Photogenic" (no effect), "Adorable" temporary charm +floor(charm/5). Resets Nude Fighting uses to 2.
- **Nude Fighting** (fight nav while uses remain): 3 rounds of attack ×max(1, charm/100) and enemy defense ×0.5; costs one use.
- **Graveyard:** after a victory while dead, gains extra favor = creature experience × `favormod`.
- **Travel:** +5 travels per day via `count-travels`.
- **Mine:** `minedeathchance`% (default 90).
- **Village (with `cities`):** lazy pack-village text, chat section `village-Kittymorph`, stables unblocked and named "Mike's Chop Shop", standard travel links.
- Uninstall moves residents to the capital and resets Kittymorphs to "unknown".

## Settings
| Setting | Description | Default |
|---|---|---|
| villagename | Name for the kittymorph village | Kittania |
| minedeathchance | Chance to die in the mine (0-100) | 90 |
| bonus | Turns penalty for being a Kittymorph (1-3) | 0 |
| mindk | Dragon kills needed before the race is available | 5 |
| favormod | Multiplier for extra favor at grave fights | 0.2 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| skill | Points in Kittymorph Nude Fighting (unused) | 0 |
| uses | Remaining uses of Nude Fighting | 0 |

## Hooks
- `chooserace`, `setrace` — selection and home city.
- `newday` — turn penalty and buffs.
- `battle-victory` — graveyard favor bonus.
- `fightnav-specialties`, `apply-specialties` — Nude Fighting.
- `count-travels` — +5 travel.
- `raceminedeath`, `racenames`.
- `villagetext`, `travel`, `validlocation`, `validforestloc`, `moderate`, `changesetting` — the village.
- `stablelocs`, `village`, `forest` — registered but not handled.

## Database & files
No tables.

## Notes
- **PHP 8:** line 129 uses an unparenthesized nested ternary (`$bonus==1?$one:$bonus==2?$two:$three`), a compile error on PHP 8 (deprecated in 7.4). The module cannot be loaded at all until it is parenthesized.
- With the default `bonus` of 0 the new-day message says the player loses "three" fights while 0 are removed; the message also gets an extra unused argument.
- The power link uses an undefined `$spec` (`skill=` empty), matching only because `'' == null`.
- `favormod` is declared `int` although its default is 0.2.
