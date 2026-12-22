# Race - Birdy

`classic-lotgd/racebirdy.php` · **Category:** Races · **Version:** 1.3 · **Author:** Victor Clarke (aka Lord Sephiroth), help from Kalazaar
**Requires:** None (village needs `cities`)
**Source:** Races__race-birdy.zip from dragonprime-reborn.ca

## Summary
A bird-folk race with a large defense bonus and its own village, Cliff Side. The author's first module; it has a bug that changes every village's chat section (see Notes) and should be fixed before use.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. `racebirdy` is a new playable race, and Resurrection refuses to start a new day for anyone who has chosen it. The module sets `accounts.race` via `chooserace`/`setrace` to a race outside the bundled set, and `resurrection_newday_validate()` throws "Invalid bundled identity" at `lib/newday_daily.php:96-97` (Resurrection v1.1.0 source) unless the race is Human, Elf, Dwarf or Troll.

## What it does
- **Race choice:** offered with at least `mindk` dragon kills (default 0) and `cost` unspent donation points (default 0); choosing it deducts `cost` points. With `cities`, home city and location become Cliff Side.
- **Combat buff "Sharp Claws"** (each new day, permanent, PvP and training): defense +2+floor(level/2).
- **PvP defense:** when attacked, +2+floor(level/5) defense and 5% less hitpoints.
- **Mine:** `minedeathchance`% (20) death chance, with a save message.
- **Village (with `cities`):** short bird-town text, egg-shaped clock, "sqwaks" sayline, chat section `village-Birdy`; travel navs and moderation.
- **Lodge:** lists the DK/donation requirement when either is above 0.
- The race text promises extra gems, but see Notes.

## Settings
| Setting | Description | Default |
|---|---|---|
| villagename | Name for the Birdy village | Cliff Side |
| minedeathchance | Percent chance to die in the mine | 20 |
| gemchance | Percent chance to find a gem on forest victory (below level 15) | 5 |
| gemmessage | Message when finding a gem | Your bridy skills allow your eyes to see the shiney... |
| mindk | Dragon kills needed | 0 |
| cost | Donation points needed | 0 |

## Player preferences
None.

## Hooks
- `chooserace`, `setrace` — offer, donation charge, home city.
- `newday` — defense buff, fixes home city.
- `pvpadjust` — defense bonus and HP reduction when attacked.
- `raceminedeath` — mine death chance.
- `villagetext`, `travel`, `validlocation`, `moderate`, `changesetting` — village.
- `charstats` — shows the race.
- `pointsdesc` — Lodge requirement text.

## Database & files
None. Uninstall/rename update `accounts` and `cities` prefs.

## Notes
- **Village bug:** in `villagetext` the closing brace of `if (location == $city)` comes too early, so the newest-player text, `section` = `village-Birdy` and gate nav are applied to **every** village. All villages then share the Birdy chat and show wrong newest-player info.
- `battle-victory` and `creatureencounter` code exists but neither hook is registered in install, so the gem bonus (`gemchance`) never happens. `validforestloc` and `racenames` are not hooked.
- The chooserace link text has an unclosed `<a>` tag and the village text starts with a stray `$`.
- `changesetting` and uninstall SQL do not escape village names.
