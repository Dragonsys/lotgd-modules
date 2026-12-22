# Race - Angel

`classic-lotgd/raceangel.php` · **Category:** Races · **Version:** 1.0 · **Author:** Jigain To'lerean
**Requires:** None declared; in practice needs `alignment` (and `cities` for the village)
**Source:** Races__DemonAngelRace.zip from dragonprime-reborn.ca

## Summary
A high-level "good" player race with a defense bonus and its own cloud village, Sidhielar. Only players with enough dragon kills and good alignment can pick it. Companion to `racedemon`.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. `raceangel` is a new playable race, and Resurrection refuses to start a new day for anyone who has chosen it. The module sets `accounts.race` via `chooserace`/`setrace` to a race outside the bundled set, and `resurrection_newday_validate()` throws "Invalid bundled identity" at `lib/newday_daily.php:96-97` (Resurrection v1.1.0 source) unless the race is Human, Elf, Dwarf or Troll.

## What it does
- **Race choice:** offered when the player has at least `mindk` dragon kills (default 18) and their `alignment` pref is above the alignment module's `goodalign` setting.
- **Home city:** with `cities`, the home city becomes the Angel village; brand-new characters (age 0) are also moved there.
- **Combat buff "Angelic Faith"** (each new day, permanent, also in PvP and training): defense raised by 1 + floor(level/5).
- When attacked in PvP or viewed via `adjuststats`, Angels get +1+floor(level/5) defense.
- **Mine:** `minedeathchance`% (default 90) chance to die.
- **Village (with `cities`):** cloud-city description, fairy clock/calendar text, navs "Alley of Holy Blades", "Street of Trading", "Divine Resting Places", chat section `village-Angel`. Registered as a location and forest location, in moderation, and in travel navs (safer travel from the capital, dangerous otherwise, superuser jump).
- Uninstall moves players in the village to the capital and resets Angels to unknown race.
- The bundled readme (`modules/raceangel/DemonAngelReadme.txt`) only explains the DK and alignment requirement.

## Settings
| Setting | Description | Default |
|---|---|---|
| villagename | Name for the Angel village | Sidhielar |
| minedeathchance | Chance for Angels to die in the mine | 90 |
| mindk | Dragon kills needed before the race is available | 18 |

## Player preferences
None.

## Hooks
- `chooserace`, `setrace` — race selection (DK and alignment check) and home city.
- `newday` — racial defense buff, fixes home city.
- `pvpadjust`, `adjuststats` — defense bonus seen by others.
- `raceminedeath` — mine death chance.
- `villagetext` — Angel village text.
- `travel`, `validlocation`, `validforestloc`, `moderate` — city registration and travel.
- `changesetting` — follows a rename of the village.
- `charstats` — shows the race.
- `racenames` — registers "Angel".

## Database & files
None. Uninstall and rename update `accounts` and `cities` home-city prefs. Readme in `modules/raceangel/`.

## Notes
- Without the `alignment` module the alignment values are empty and the comparison is never true, so the race is never offered (the readme admits this was untested).
- Calendar text uses schema `modules-raceangel` (typo) instead of `module-raceangel`.
- Clone of the core Troll/Dwarf race pattern; uninstall SQL does not escape village names.
