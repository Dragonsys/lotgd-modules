# Race - Ork

`classic-lotgd/raceork.php` · **Category:** Races · **Version:** 1.03 · **Author:** Arvex
**Requires:** racetroll 1.0; `alignment` recommended
**Source:** Races__raceork.zip from dragonprime-reborn.ca

## Summary
A German-language Ork race that lives in the Troll village. Orks get a level-scaling attack buff, and with the `alignment` module evil Orks get extra PvP fights while "good" Orks lose one.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. `raceork` is a new playable race, and Resurrection refuses to start a new day for anyone who has chosen it. The module sets `accounts.race` via `chooserace`/`setrace` to a race outside the bundled set, and `resurrection_newday_validate()` throws "Invalid bundled identity" at `lib/newday_daily.php:96-97` (Resurrection v1.1.0 source) unless the race is Human, Elf, Dwarf or Troll.

## What it does
- **Race choice:** always offered (German text about growing up in servitude). Home city is the Troll village (`racetroll`) or the capital; brand-new characters are moved there.
- **Setrace:** with `alignment`, the player loses `loss` alignment (default 10) each time the race is chosen.
- **New day:** permanent "Ork Brutalität" buff, `+1 + floor(level/5)` attack (PvP and training). With `alignment` active: alignment ≤ `align` (default 33) gives +2 PvP fights; otherwise -1 PvP fight.
- **PvP:** an Ork defender gets `+1 + floor(level/5)` attack and defense.
- **Mine:** `minedeathchance`% (default 90), with a German escape message.
- **Character stats:** "Rasse: Ork" under a "Dein Profil" heading.
- Uninstall resets Orks to "unknown".

## Settings
| Setting | Description | Default |
|---|---|---|
| minedeathchance | Chance for Orks to die in the mine (0-100) | 90 |
| loss | Alignment lost when choosing this race | 10 |
| align | Alignment at or below which extra PvP fights are granted | 33 |

## Player preferences
None.

## Hooks
- `chooserace`, `setrace` — selection, alignment loss, home city.
- `newday` — attack buff and PvP fight adjustment.
- `pvpadjust` — defender bonus.
- `charstats`, `raceminedeath`, `racenames`.

## Database & files
- Code is split into include files in `modules/arvex/raceork/` (`raceork_install.php`, `_uninstall`, `_dohook`, `_chooserace`, `_setrace`, `_newday`, `_pvpadjust`, `_raceminedeath`, `_charstats`, `_checkcity`); `raceork_dohook.php` runs on every hook to load the city and settings.
- `modules/raceork/arvex/raceork/raceork_versionhistory.txt` is the German changelog.

## Notes
- The install check for `racetroll` does `return false` inside an included file, which only ends the include; `raceork_install()` still returns true, so without `racetroll` the module installs with no hooks.
- `raceork_uninstall()` does not return the include's result (returns null), which core may treat as a failed uninstall.
- Setrace stores the "newest resident" under the literal key `newest-$city` (single quotes), so the village's newest-player display is never updated.
- German text is stored in ISO-8859-1.
