# Race - Elemental

`classic-lotgd/raceelemental.php` · **Category:** Races · **Version:** 0.9.2 · **Author:** shadowblack
**Requires:** None (village needs `cities`)
**Source:** Races__raceelemental.zip from dragonprime-reborn.ca

## Summary
A race with its own village, Elemenia, that gets one of four random elemental buffs each day (flame shield, healing, stone skin or wind blades). Unlocked after a few dragon kills.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. The module adds a playable race, but a player who picks it could never finish a new day. It writes the race to `accounts.race` through `chooserace`/`setrace`, and `resurrection_newday_validate()` (`lib/newday_daily.php`, lines 96-97 of the Resurrection v1.1.0 source) throws "Invalid bundled identity" for anything except Human, Elf, Dwarf or Troll.

## What it does
- **Race choice:** offered with at least `mindk` dragon kills (default 5). With `cities`, home city becomes Elemenia; new characters (age 0) are moved there.
- **New day:** one random permanent buff (not in training; PvP per setting):
  1. **Flame Shield** — damage shield 0.5 (attackers take half the damage they deal).
  2. **Water Healing** — regenerates `level` HP per round.
  3. **Stone Skin** — defense ×1.2, enemy damage ×0.8.
  4. **Wind Blades** — 1+round(level/5) minions hitting for 0 to round(DK/10)+5 each.
- **Mine:** `minedeathchance`% (default 0), with a save message.
- **Village (with `cities`):** timeless stone city text, floating-flame clock, wind calendar, navs "Elemental Gates", "Eternal Flame Grounds", "Earth Storages", "River of Relaxation", "The Whispering Winds", chat section `village-Elemental`; travel navs, valid location/forest location, moderation.

## Settings
| Setting | Description | Default |
|---|---|---|
| mindk | Dragon kills needed | 5 |
| villagename | Name for the elemental village | Elemenia |
| minedeathchance | Chance for Elementals to die in the mine | 0 |
| water | Water Healing works in PvP | 0 |
| air | Wind Blades work in PvP | 0 |
| earth | Stone Skin works in PvP | 0 |
| fire | Flame Shield works in PvP | 0 |

## Player preferences
None.

## Hooks
- `chooserace`, `setrace` — offer and home city.
- `newday` — random elemental buff, fixes home city.
- `raceminedeath` — mine death chance.
- `villagetext`, `travel`, `validlocation`, `validforestloc`, `moderate`, `changesetting` — village.
- `charstats`, `racenames` — race display.
- `training-victory` — registered, but there is no handler.

## Database & files
None. Uninstall/rename update `accounts` and `cities` prefs (not escaped).

## Notes
- Stone Skin uses an undefined `$stone` for `allowinpvp`, so the `earth` setting has no effect (never in PvP).
