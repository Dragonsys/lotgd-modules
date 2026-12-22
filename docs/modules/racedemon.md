# Race - Demon

`classic-lotgd/racedemon.php` · **Category:** Races · **Version:** 1.0 · **Author:** Jigain To'lerean
**Requires:** None declared; in practice needs `alignment` (and `cities` for the village)
**Source:** Races__DemonAngelRace.zip from dragonprime-reborn.ca

## Summary
A high-level "evil" player race with an attack bonus and its own underworld village, Tartaros. Only players with enough dragon kills and evil alignment can pick it. Companion to `raceangel`.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. The race it adds cannot be played here: once a player picks it, the new day stops working. The module puts a non-bundled race into `accounts.race` through `chooserace`/`setrace`, and the check at `lib/newday_daily.php:96-97` in the Resurrection v1.1.0 source (`resurrection_newday_validate()`) throws "Invalid bundled identity" for any race other than Human, Elf, Dwarf or Troll.

## What it does
- **Race choice:** offered when the player has at least `mindk` dragon kills (default 18) and their `alignment` pref is below the alignment module's `evilalign` setting.
- **Home city:** with `cities`, the home city becomes the Demon village; brand-new characters (age 0) are also moved there.
- **Combat buff "Demonic Strength"** (each new day, permanent, also in PvP and training): attack raised by 1 + floor(level/5).
- When attacked in PvP or viewed via `adjuststats`, Demons get +1+floor(level/5) attack.
- **Mine:** `minedeathchance`% (default 25) chance to die.
- **Village (with `cities`):** barren underworld description, demon clock/calendar text, navs "Unholy Services", "Evil Equipment", "Tavern Hellhole", chat section `village-Demon`. Registered as a location and forest location, in moderation and travel navs.
- Uninstall moves players in the village to the capital and resets Demons to unknown race.
- Readme: `modules/raceangel/DemonAngelReadme.txt` (shared with the Angel race).

## Settings
| Setting | Description | Default |
|---|---|---|
| villagename | Name for the Demon village | Tartaros |
| minedeathchance | Chance for Demons to die in the mine | 25 |
| mindk | Dragon kills needed before the race is available | 18 |

## Player preferences
None.

## Hooks
- `chooserace`, `setrace` — race selection (DK and alignment check) and home city.
- `newday` — racial attack buff, fixes home city.
- `pvpadjust`, `adjuststats` — attack bonus seen by others.
- `raceminedeath` — mine death chance.
- `villagetext` — Demon village text.
- `travel`, `validlocation`, `validforestloc`, `moderate` — city registration and travel.
- `changesetting` — follows a rename of the village.
- `charstats` — shows the race.
- `racenames` — registers "Demon".

## Database & files
None. Uninstall and rename update `accounts` and `cities` home-city prefs.

## Notes
- Without the `alignment` module the race is never offered (empty values never compare as less-than).
- Calendar text uses schema `modules-racedemon` (typo). Code is a near-copy of `raceangel`.
