# Race - Draconis (city)

`classic-lotgd/racedraconis.php` · **Category:** Races · **Version:** 1.31 · **Author:** T. J. Brumfield - Enderandrew
**Requires:** alignment 1.71
**Source:** Races__racedraconis.zip from dragonprime-reborn.ca

## Summary
A half-dragon race whose power grows the more evil the player's alignment is, with its own village, Cecrops. Good-aligned Draconis are heavily penalized. Other modules (e.g. `racedarkpixie`) use its village.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. `racedraconis` is a new playable race, and Resurrection refuses to start a new day for anyone who has chosen it. The module sets `accounts.race` via `chooserace`/`setrace` to a race outside the bundled set, and `resurrection_newday_validate()` throws "Invalid bundled identity" at `lib/newday_daily.php:96-97` (Resurrection v1.1.0 source) unless the race is Human, Elf, Dwarf or Troll.

## What it does
- **Install:** refuses unless `alignment` is installed. Also renames race `draconis` to `Draconis` and moves `village-Cecrops` commentary to `village-Draconis`.
- **Race choice:** offered with at least `mindk` dragon kills (0) and `cost` unspent donation points (0). Choosing it lowers alignment by 5. With `cities`, home city and location become Cecrops. (Unlike similar modules, it does not charge the `cost` points.)
- **New day**, based on `draconis = 50 − alignment`:
  - alignment 50 or more (draconis ≤ 0): "Draconic Curse" buff with a **negative** attack multiplier, which effectively leaves the player unable to deal damage, plus a scolding message.
  - otherwise: +draconis hitpoints (up to +50) and +draconis/5 forest fights. At alignment 0 exactly, also a permanent "Draconic Power" buff (attack +1+floor(level/5)).
- **Mine:** `minedeathchance`% (75), with a save message.
- **Village (with `cities`):** organic "husks and wombs" city text, dragonfly-fairy clock and calendar, "mutters" sayline, navs "Town Gates", "Dragon Arena", "The Bazaar", "The Wyrm in the Bottle", chat section `village-Draconis`; travel navs, valid location, moderation.
- **Lodge:** lists the DK/donation requirement when either is above 0.
- Readme: `modules/racedraconis/readme.txt` (background; mentions a second, Troll-city version not included here).

## Settings
| Setting | Description | Default |
|---|---|---|
| villagename | Name for the Draconis village | Cecrops |
| minedeathchance | Chance for Draconis to die in the mine | 75 |
| mindk | Dragon kills needed | 0 |
| cost | Donation points needed (checked, not spent) | 0 |

## Player preferences
None.

## Hooks
- `chooserace`, `setrace` — offer, alignment −5, home city.
- `newday` — alignment-based HP, turns and buffs.
- `pvpadjust` — intended to change the opponent's attack by alignment (has no effect, see Notes).
- `raceminedeath` — mine death chance.
- `villagetext`, `travel`, `validlocation`, `moderate`, `changesetting` — village.
- `charstats` — shows the race.
- `pointsdesc` — Lodge requirement text.

## Database & files
No tables. Install updates `accounts.race` and `commentary.section` once. Uninstall/rename update `accounts` and `cities` prefs (not escaped).

## Notes
- `get_align()` and `align()` are called on every hook without including `modules/alignment/func.php`; whether they exist depends on the alignment module having loaded that file earlier in the request, otherwise this is a fatal error.
- `pvpadjust` edits the global `$badguy` instead of `$args` (and has a `$baduy` typo), so it changes nothing. It is also written to apply to every PvP target, not just Draconis.
- The "Draconic Curse" uses `atkmod` of −1 × (normal bonus), i.e. a negative attack multiplier; much harsher than the text suggests.
- The install function does not `return true`.
- `(int)$draconis/5` gives a fractional number of turns.
