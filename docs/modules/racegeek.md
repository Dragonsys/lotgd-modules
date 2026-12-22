# Race - Geek

`classic-lotgd/racegeek.php` · **Category:** Races · **Version:** 0.1 · **Author:** Gordon McCallum
**Requires:** None (village needs `cities`)
**Source:** Races__racegeek.zip from dragonprime-reborn.ca

## Summary
A joke computer-geek race with a defense bonus and its own village, "Program Files". A copy of the Toki (`racebunny`) template, with the same unregistered gem/gold hooks. The village text includes adult references ("booze and porn sites").

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. Picking this race would lock a player out of the new day. `chooserace`/`setrace` store a race that is not one of the four bundled ones in `accounts.race`, and `resurrection_newday_validate()` (`lib/newday_daily.php:96-97` in the Resurrection v1.1.0 source) throws "Invalid bundled identity" for every race but Human, Elf, Dwarf and Troll.

## What it does
- **Race choice:** offered with at least `mindk` dragon kills (0) and `cost` unspent donation points (0); choosing it deducts `cost`. With `cities`, home city and location become Program Files.
- **Combat buff "Binary Field"** (each new day, permanent, PvP and training): defense +2+floor(level/5).
- **PvP:** when attacked, +2+floor(level/5) defense and 5% less hitpoints.
- **Mine:** `minedeathchance`% (20), with a save message.
- **Village (with `cities`):** bedroom/VR text, taskbar clock, calendar, "types" sayline, chat section `village-Geek`; travel navs and moderation.
- **Lodge:** lists the DK/donation requirement when either is above 0.

## Settings
| Setting | Description | Default |
|---|---|---|
| villagename | Name for the Geek village | Program Files |
| minedeathchance | Percent chance to die in the mine | 20 |
| gemchance | Percent chance to find a gem on forest victory (unused) | 5 |
| gemmessage | Gem message (unused) | Your Electronic Gem Radar starts to beep... |
| goldloss | Percent less gold (unused) | 10 |
| mindk | Dragon kills needed | 0 |
| cost | Donation points needed | 0 |

## Player preferences
None.

## Hooks
- `chooserace`, `setrace` — offer, donation charge, home city.
- `newday` — defense buff, fixes home city.
- `pvpadjust` — defense bonus, HP reduction when attacked.
- `raceminedeath` — mine death chance.
- `villagetext`, `travel`, `validlocation`, `moderate`, `changesetting` — village.
- `charstats` — shows the race.
- `pointsdesc` — Lodge requirement text.

## Database & files
None. Uninstall/rename update `accounts` and `cities` prefs (not escaped).

## Notes
- `battle-victory` and `creatureencounter` handlers exist but are not registered, so the gem and gold settings do nothing.
- Not registered for `racenames` or `validforestloc`.
