# Race - Fiend

`classic-lotgd/racefiend.php` · **Category:** Races · **Version:** 1.01 · **Author:** Jonathan Newton
**Requires:** None (village needs `cities`)
**Source:** Races__racefiend0.zip from dragonprime-reborn.ca

## Summary
A fire-and-brimstone race with a small defense bonus and its own village, Pythirian. It shares its author and code base with `racecelestial`.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. `racefiend` is a new playable race, and Resurrection refuses to start a new day for anyone who has chosen it. The module sets `accounts.race` via `chooserace`/`setrace` to a race outside the bundled set, and `resurrection_newday_validate()` throws "Invalid bundled identity" at `lib/newday_daily.php:96-97` (Resurrection v1.1.0 source) unless the race is Human, Elf, Dwarf or Troll.

## What it does
- **Race choice:** offered with at least `mindk` dragon kills (default 0). With `cities`, home city and location become Pythirian.
- **Combat buff "Fiendish Awareness"** (each new day, permanent, PvP and training): defense +1+floor(level/5).
- **PvP:** when attacked, +1 defense.
- **Mine:** `minedeathchance`% (30).
- **Village (with `cities`):** brimstone-pit city text, whispering clock, "growls" sayline, navs "Fire and Brimstone", "Fields of Death", "Hells Bells", "The Brimstone Inn", chat section `village-Fiend`; travel navs, valid location/forest location, moderation.

## Settings
| Setting | Description | Default |
|---|---|---|
| villagename | Name for the Fiend village | Pythirian |
| minedeathchance | Chance for Fiends to die in the mine | 30 |
| mindk | Dragon kills needed | 0 |

## Player preferences
None.

## Hooks
- `chooserace`, `setrace` — offer and home city.
- `newday` — defense buff, fixes home city.
- `pvpadjust` — +1 defense when attacked.
- `raceminedeath` — mine death chance.
- `villagetext`, `travel`, `validlocation`, `validforestloc`, `moderate`, `changesetting` — village.
- `charstats`, `racenames` — race display.

## Database & files
Install moves commentary from section `village-Pythirian` to `village-Fiend`. Uninstall/rename update `accounts` and `cities` prefs.

## Notes
- Description says "Attack + 3"; the buff actually raises defense.
- `$lzrd` reads a nonexistent `$session['user']['Fiendish Awareness']` field and is unused (undefined-index notice).
- `changesetting` reacts to any module's `villagename` change and does not escape names.
- `racecelestial`'s install also moves `village-Pythirian` commentary (into its own section); install order decides who gets old chat.
- The buff has no `schema`.
