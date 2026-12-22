# Race - Titan (city)

`classic-lotgd/racetitan.php` · **Category:** Races · **Version:** 1.31 · **Author:** T. J. Brumfield - Enderandrew
**Requires:** alignment 1.71
**Source:** Races__racetitan.zip from dragonprime-reborn.ca

## Summary
A half-god player race with its own city, Promethopolis, whose daily bonuses depend on the player's alignment (from the `alignment` module). Good Titans get extra hit points and forest fights; neutral or evil Titans get an attack penalty.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. The module adds a playable race, but a player who picks it could never finish a new day. It writes the race to `accounts.race` through `chooserace`/`setrace`, and `resurrection_newday_validate()` (`lib/newday_daily.php`, lines 96-97 of the Resurrection v1.1.0 source) throws "Invalid bundled identity" for anything except Human, Elf, Dwarf or Troll.

## What it does
- Offered on the race choice screen to players with at least `mindk` dragon kills and `cost` unspent donation points (both default 0). Note that, unlike similar modules, the donation cost is only a threshold and is never deducted.
- On choosing: +5 alignment (`align("5")`), home city set to the Titan village, and new characters become its newest resident.
- **Every new day**, with alignment `al` and `titan = al - 49`:
  - `titan <= 0` (alignment 49 or lower): "Titanic Burden" buff, permanent, with a negative attack modifier (see Notes).
  - Otherwise: +`titan` hit points and +`titan/5` forest fights for the day. If `titan` is exactly 50 (alignment 99), also the "Titanic Power" buff (attack increased by about 1+floor(level/5)).
- **Village** (`villagename`, default Promethopolis) with `cities`: travel links from the capital and other cities, superuser link, custom village text with fairy clock/calendar, navs renamed ("Hall of Heroes", "Ambrosia and Ale", "The Twin Gates", "The Bazaar"), own commentary section `village-Titan`.
- **Mine:** `minedeathchance`% (default 75) death chance.
- **Points page:** shows the DK and donation requirement if either is set.
- Install renames any lowercase `titan` race to `Titan` and moves old `village-Promethopolis` commentary to `village-Titan`. Renaming the village moves players and home-city prefs. Uninstall moves residents to the capital and resets the race.

## Settings
| Setting | Description | Default |
|---|---|---|
| villagename | Name for the Titan village | Promethopolis |
| minedeathchance | Chance for Titan to die in the mine | 75 |
| mindk | DKs needed before the race is available | 0 |
| cost | Donation points needed before the race is available | 0 |

## Player preferences
None (uses the `alignment` module's pref).

## Hooks
- `chooserace`, `setrace` — race option and setup.
- `newday` — alignment-based bonus or penalty.
- `villagetext`, `travel`, `validlocation`, `moderate`, `changesetting` — the city.
- `charstats` — Race line.
- `raceminedeath` — mine death chance.
- `pointsdesc` — requirement line.
- `pvpadjust` — intended alignment-based PvP changes (no effect, see Notes).

## Database & files
No tables. Updates `accounts` (race, location), `commentary` (section rename on install) and `module_userprefs` (cities homecity). `modules/racetitan/readme.txt` describes the module; it mentions a second "shared city" version that is not in this archive.

## Notes
- The "Titanic Burden" `atkmod` is `-1 × (1+floor(level/5))/attack`, a negative multiplier, which makes the player's attack zero or negative rather than slightly lower.
- `(int)$titan/5` casts before dividing, so the bonus turns can be fractional (e.g. 1.2).
- The setrace text says good-aligned Titans are penalised; the code does the opposite (low alignment is penalised).
- `pvpadjust` edits the global `$badguy` (and a typo `$baduy`) instead of `$args`, so it changes nothing.
- `racetitan_install()` does not `return true` after adding hooks; depending on the core version this can make the install report failure.
- `$al` is undefined if `alignment` is inactive.
- Not registered with `racenames`.
