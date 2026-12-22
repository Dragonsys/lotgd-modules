# Race - Goth

`classic-lotgd/racegoth.php` · **Category:** Races · **Version:** 1.0 · **Author:** Justin (Diego) Holland based on Vampire by Chris Vorndran
**Requires:** None (the village needs `cities`)
**Source:** Races__racegoth0.zip from dragonprime-reborn.ca

## Summary
A Goth race (based on the Vampire race) whose attack bonus grows with the player's favor with Ramius, plus its own village, "Music City". Goths die in the mine 90% of the time by default.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. New day would fail for anyone who picked this race. `racegoth` adds the race by setting `accounts.race` through `chooserace`/`setrace`, but Resurrection only accepts Human, Elf, Dwarf and Troll: `resurrection_newday_validate()` throws "Invalid bundled identity" for the rest (`lib/newday_daily.php:96-97`, Resurrection v1.1.0 source).

## What it does
- **Race choice:** offered once the player has `mindk` dragon kills (default 5). Sets the `cities` home city to the Goth village and moves the player there.
- **New day:** permanent "Gothic Lust" buff with attack modifier `1 + (1 + floor(favor / favorratio)) / attack` (PvP and training). With the default ratio of 50, every 50 favor adds one more point of effective attack.
- **PvP:** a Goth defender gets +1 defense.
- **Mine:** `minedeathchance`% (default 90) chance to die.
- **Character stats:** "Race: Goth" under Vital Info.
- **Village (with `cities`):** tomb-like description, bat clock, "chants" say line, navs renamed "Nether Regions", "The Stage", "Gothic Housing", "Crimson Avenue"; chat section `village-Goth`. Registered as valid location/forest location and for moderation.
- **Travel:** standard safer/more dangerous travel and superuser links.
- Install moves old `village-Music City` commentary to `village-Goth`. Uninstall moves residents to the capital and resets Goths to "unknown".

## Settings
| Setting | Description | Default |
|---|---|---|
| villagename | Name for the goth village | Music City |
| favorratio | Divide favor by this to define the attack buff | 50 |
| max | Cap for the favor buff calculation | 5 |
| minedeathchance | Chance for Goths to die in the mine (0-100) | 90 |
| mindk | Dragon kills needed before the race is available | 5 |

## Player preferences
None.

## Hooks
- `chooserace`, `setrace` — selection and home city.
- `newday` — favor-based attack buff.
- `pvpadjust` — +1 defense for Goth defenders.
- `charstats` — race line.
- `raceminedeath` — mine death chance.
- `villagetext`, `travel`, `validlocation`, `validforestloc`, `moderate` — the village.
- `changesetting` — follow a village rename.
- `racenames` — registers "Goth".

## Database & files
No tables. Updates `accounts`, `commentary` (install) and `module_userprefs`.

## Notes
- The `max` cap does nothing: the capped value is stored in `$goth`, but the buff uses the uncapped `$vamp`.
- A `favorratio` of 0 causes a division by zero.
- `changesetting` does not check which module's `villagename` changed, so renaming any other module's village also runs its location UPDATEs.
- Village names go into SQL and travel URLs unescaped; the default name contains a space.
- Most village texts have no translation schema.
