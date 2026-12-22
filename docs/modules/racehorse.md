# Race - Equine

`classic-lotgd/racehorse.php` · **Category:** Races · **Version:** 1.1 · **Author:** Rowne Mastaile
**Requires:** None (the village needs `cities`; the travel bonus needs a one-line edit to `cities.php` or `worldmap.php`)
**Source:** Races__racehorse-098.zip from dragonprime-reborn.ca

## Summary
A horse-folk race whose only bonus is 20 extra travel points per day, plus its own grassland village (Breyar by default) with a re-themed stable. The travel bonus only works after a manual edit to the travel module.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. The module adds a playable race, but a player who picks it could never finish a new day. It writes the race to `accounts.race` through `chooserace`/`setrace`, and `resurrection_newday_validate()` (`lib/newday_daily.php`, lines 96-97 of the Resurrection v1.1.0 source) throws "Invalid bundled identity" for anything except Human, Elf, Dwarf or Troll.

## What it does
- **Race choice:** always offered. Sets the `cities` home city to the Equine village and moves the player there.
- **New day:** prints "you gain 20 extra travel points" and adds "Race (Equine): 1" to the turn breakdown, but no forest fight is actually added.
- **Travel bonus:** the module answers a custom `equinetravel` hook by adding 20 to `available` travel. Per `modules/racehorse/installation.txt`, add `modulehook("equinetravel");` on a new line after the `$args['available'] += get_module_setting...` line in `modules/cities.php` (or `modules/worldmap.php`).
- No combat buff.
- **Mine:** `minedeathchance`% (default 90).
- **Character stats:** "Race: Equine".
- **Village (with `cities`):** grassland text, sundial clock and calendar, "Village Boundaries" gate nav, chat section `village-Equine`. The stables are unblocked there and re-themed as "Swifthoof's Irrelevancies" (all stable texts replaced); the village is registered as a stable location.
- **Travel:** standard safer/more dangerous and superuser travel links.
- Uninstall moves residents to the capital and resets Equines to "unknown".

## Settings
| Setting | Description | Default |
|---|---|---|
| villagename | Name for the Equine village | Breyar |
| minedeathchance | Chance for Equines to die in the mine (0-100) | 90 |

## Player preferences
None.

## Hooks
- `chooserace`, `setrace` — selection and home city.
- `newday` — home-city check and travel message.
- `equinetravel` — +20 travel (custom hook, needs the core edit).
- `charstats`, `raceminedeath`.
- `villagetext`, `travel`, `validlocation`, `moderate` — the village.
- `stabletext`, `stablelocs` — re-themed stable in the village.
- `changesetting` — follow a village rename.

## Database & files
No tables. `modules/racehorse/installation.txt` holds the travel edit.

## Notes
- The `equinetravel` modulehook call passes no arguments in the readme's snippet (`modulehook("equinetravel")`), so the returned `$args['available']` is discarded and the +20 is lost unless the edit is written as `$args = modulehook("equinetravel", $args);`.
- The calendar string uses plain `%s` placeholders in an order that may not match what `calendar` passes.
- No `racenames` hook. Village names are unescaped in SQL and unencoded in travel URLs.
