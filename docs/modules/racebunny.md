# Race - Toki

`classic-lotgd/racebunny.php` · **Category:** Races · **Version:** 1.3 · **Author:** Billie Kennedy
**Requires:** None (village needs `cities`)
**Source:** Races__racebunny.zip from dragonprime-reborn.ca

## Summary
A rabbit-folk race ("Toki") with a defense bonus and its own hill village, Under Hill. Can be made a Lodge/donation reward by setting a point cost.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. New day would fail for anyone who picked this race. `racebunny` adds the race by setting `accounts.race` through `chooserace`/`setrace`, but Resurrection only accepts Human, Elf, Dwarf and Troll: `resurrection_newday_validate()` throws "Invalid bundled identity" for the rest (`lib/newday_daily.php:96-97`, Resurrection v1.1.0 source).

## What it does
- **Race choice:** offered with at least `mindk` dragon kills (0) and `cost` unspent donation points (0); choosing it deducts `cost`. With `cities`, home city and location become Under Hill.
- **Combat buff "Rabbit-like Reflexes"** (each new day, permanent, PvP and training): defense +2+floor(level/5).
- **PvP defense:** when attacked, +2+floor(level/5) defense and 5% less hitpoints.
- **Mine:** `minedeathchance`% (20), with a save message.
- **Village (with `cities`):** clove-farm valley text, butterfly clock, rock calendar, "gossips" sayline, chat section `village-Toki`; travel navs, moderation.
- **Lodge:** lists the DK/donation requirement when either is above 0.

## Settings
| Setting | Description | Default |
|---|---|---|
| villagename | Name for the Toki village | Under Hill |
| minedeathchance | Percent chance to die in the mine | 20 |
| gemchance | Percent chance to find a gem on forest victory | 5 |
| gemmessage | Message when finding a gem | Your Toki nose wiggles and tickles, you notice a gem! |
| goldloss | Percent less gold from creatures | 10 |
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
- `battle-victory` and `creatureencounter` handlers exist but are never registered, so the advertised extra gems (`gemchance`) and gold loss (`goldloss`) never apply. `validforestloc` and `racenames` are not hooked.
- `changesetting` and uninstall SQL do not escape village names.
