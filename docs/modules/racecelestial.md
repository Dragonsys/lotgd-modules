# Race - Celestial

`classic-lotgd/racecelestial.php` · **Category:** Races · **Version:** 1.01 · **Author:** Jonathan Newton
**Requires:** None (village needs `cities`)
**Source:** Races__racecelestial0.zip from dragonprime-reborn.ca

## Summary
A cloud-dwelling race with a small combat buff and its own village, Tyranith. Described as an attack race, but the daily buff actually raises defense.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. New day would fail for anyone who picked this race. `racecelestial` adds the race by setting `accounts.race` through `chooserace`/`setrace`, but Resurrection only accepts Human, Elf, Dwarf and Troll: `resurrection_newday_validate()` throws "Invalid bundled identity" for the rest (`lib/newday_daily.php:96-97`, Resurrection v1.1.0 source).

## What it does
- **Race choice:** offered with at least `mindk` dragon kills (default 0). With `cities`, home city and location become Tyranith.
- **Combat buff "Celestial Awareness"** (each new day, permanent, PvP and training): defense +1+floor(level/5).
- **PvP:** when attacked, the Celestial gets +1 attack.
- **Mine:** `minedeathchance`% (30).
- **Village (with `cities`):** cloud-city text, whispering clock, "chants" sayline, navs "The Clouds", "Floating Battles", "Cloud Stores", "Sky Drinks", chat section `village-celestial`; travel navs, valid location/forest location, moderation.

## Settings
| Setting | Description | Default |
|---|---|---|
| villagename | Name for the Celestial village | Tyranith |
| minedeathchance | Chance for Celestials to die in the mine | 30 |
| mindk | Dragon kills needed before the race is available | 0 |

## Player preferences
None.

## Hooks
- `chooserace`, `setrace` — offer and home city.
- `newday` — defense buff, fixes home city.
- `pvpadjust` — +1 attack when attacked.
- `raceminedeath` — mine death chance.
- `villagetext`, `travel`, `validlocation`, `validforestloc`, `moderate`, `changesetting` — village.
- `charstats`, `racenames` — race display ("celestial", lowercase).

## Database & files
On install it runs `UPDATE commentary SET section='village-celestial' WHERE section='village-Pythirian'`, moving any chat from a "Pythirian" village into this one (left over from `racefiend`, whose village defaults to Pythirian). Uninstall/rename update `accounts` and `cities` prefs.

## Notes
- Description says "Attack + 3" and setrace says "You gain extra attack!", but the buff uses `defmod` (defense).
- `$celest` reads a nonexistent `$session['user']['Celestial Awareness']` field and is never used (undefined-index notice).
- `changesetting` reacts to any module's `villagename` change and does not escape names.
- The buff has no `schema`, so its name is translated under the default schema.
