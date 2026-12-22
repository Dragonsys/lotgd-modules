# Race - Dark Felyne

`classic-lotgd/racedarkfelyne.php` · **Category:** Races · **Version:** 1.0 · **Author:** Akutozo, based off Shannon Brown's Felyne
**Requires:** None
**Source:** DarkFelyne.zip from dragonprime-reborn.ca

## Summary
A dark variant of the core Felyne (cat) race with a defense bonus. Much of the module is unfinished: the village, gem bonus and gold loss do not work, and the race name contains a colour code. Not recommended without fixes.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. New day would fail for anyone who picked this race. `racedarkfelyne` adds the race by setting `accounts.race` through `chooserace`/`setrace`, but Resurrection only accepts Human, Elf, Dwarf and Troll: `resurrection_newday_validate()` throws "Invalid bundled identity" for the rest (`lib/newday_daily.php:96-97`, Resurrection v1.1.0 source).

## What it does
- **Race choice:** offered with at least `mindk` dragon kills (default 3). The intro text is cut off and prints "In the city of 1, your race of Dark Felynes, ".
- **Home city:** always the capital (it looks for a module named "raceDakar Si", which does not exist). New characters (age 0) are moved there.
- **Combat buff "Dark Dexterity"** (each new day, permanent, PvP and training): defense +5+floor(level/5), but enemies deal 5% more damage (`badguydmgmod` 1.05).
- **PvP:** when attacked, +5+floor(level/5) defense.
- **Mine:** `minedeathchance`% (25), with a save message.

## Settings
| Setting | Description | Default |
|---|---|---|
| villagename | Name for the Dark Felyne village (unused) | Dakar Si |
| minedeathchance | Percent chance to die in the mine | 25 |
| goldgemchance | Percent chance to find a gem on forest victory (unused) | 10 |
| goldgemmessage | Gem message (unused) | Your Dark Felyne senses tingle, and you notice a gem! |
| goldloss | Percent less gold (unused) | 10 |
| mindk | Dragon kills needed | 3 |

## Player preferences
None.

## Hooks
- `chooserace`, `setrace` — offer and home city.
- `newday` — defense buff.
- `pvpadjust` — defense bonus when attacked.
- `raceminedeath` — mine death chance.
- `charstats`, `racenames` — race display.
- `villagetext`, `travel`, `validlocation`, `moderate`, `changesetting` — registered but have no handler code, so they do nothing.

## Database & files
Install renames commentary section `village-Dakar Si` to `village-darkfelyne`. Uninstall moves players out of the (nonexistent) village and resets race `darkfelyne`.

## Notes
- The race is stored as `` `)Dark Felyne `` (with a colour code and a space), and this value is put in the `setrace` URL.
- Uninstall resets `darkfelyne`, which never matches the stored race, so players keep the race after uninstall.
- `checkcity` compares against `` `_Dark Felyne ``, which never matches, so the home city is never corrected.
- Handlers for `battle-victory`, `creatureencounter` and `adjuststats` exist but are not registered, so the gem and gold settings do nothing.
- Buff and mine schema are written `module=racedarkfelyne` instead of `module-racedarkfelyne`.
