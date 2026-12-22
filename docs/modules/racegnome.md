# Race - Gnome (city)

`classic-lotgd/racegnome.php` · **Category:** Races · **Version:** 1.34 · **Author:** T. J. Brumfield - Enderandrew
**Requires:** None (the village needs `cities`)
**Source:** Races__racegnome.zip from dragonprime-reborn.ca

## Summary
A gem-obsessed Gnome race with its own village (Elysombra by default). Gnomes find extra gems in forest fights and get bonus hit points each day based on how many gems they carry, at the cost of 10% attack.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. The module adds a playable race, but a player who picks it could never finish a new day. It writes the race to `accounts.race` through `chooserace`/`setrace`, and `resurrection_newday_validate()` (`lib/newday_daily.php`, lines 96-97 of the Resurrection v1.1.0 source) throws "Invalid bundled identity" for anything except Human, Elf, Dwarf or Troll.

## What it does
- **Race choice:** offered once the player has `mindk` dragon kills and at least `cost` unspent donation points (the points are only checked, not spent). Sets the `cities` home city and moves the player to the gnome village; brand-new characters become its "newest" resident.
- **New day:** the player gains `level × gems / 2` hit points (not capped) and gets a permanent "Crystal Obsession" buff: attack ×0.9, damage taken ×1.05 (works in PvP and training). If `marriedto` is 1, +1 charm every day.
- **Forest victories:** below level 15, `gemchance`% (default 5) chance to find a gem, with `gemmessage` shown.
- **Mine:** `minedeathchance`% (default 80) chance to die, with a gnome-specific survival message.
- **Character stats:** adds "Race: Gnome" under Vital Info.
- **Village (with `cities`):** crystal-themed text, fairy clock/calendar, "mutters" say line, renamed navs ("Gem-Encrusted Gates", "The Academy", "Goods and Services", "Crystaline Cafe"), chat section `village-Gnome`.
- **Travel:** "Safer Travel" from the capital, "More Dangerous Travel" elsewhere; superuser direct link.
- **Lodge points list:** describes the DK/donation requirement when either is set.
- Install renames old lowercase `gnome` races and moves commentary from `village-Elysombra` to `village-Gnome`. Uninstall moves residents to the capital and resets Gnomes to "unknown".
- The readme mentions a second version sharing the dwarf city; only the own-city version is in this repo.

## Settings
| Setting | Description | Default |
|---|---|---|
| villagename | Name for the Gnome village | Elysombra |
| minedeathchance | Chance for Gnomes to die in the mine (0-100) | 80 |
| mindk | Dragon kills needed before the race is available | 0 |
| cost | Donation points needed before the race is available | 0 |
| gemchance | Percent chance to find a gem on battle victory | 5 |
| gemmessage | Message shown when finding a gem | `&Your Gnome nose and cheeks turn a ruddy red as you gleefully discover a `%gem`&! |

## Player preferences
None.

## Hooks
- `chooserace`, `setrace` — selection, home city.
- `newday` — gem-based hit points, buff, charm.
- `battle-victory` — gem find.
- `charstats` — race line.
- `pvpadjust` — intended to lower a Gnome defender's attack.
- `raceminedeath` — mine death chance.
- `villagetext`, `travel`, `validlocation`, `moderate` — the village.
- `changesetting` — follow a village rename.
- `pointsdesc` — requirement text.

## Database & files
No tables. Updates `accounts`, `commentary` (install) and `module_userprefs`. `modules/racegnome/readme.txt` is the original readme.

## Notes
- The daily hit-point bonus scales with gems without limit, so a gem-rich Gnome can start each day with thousands of extra HP.
- `pvpadjust` changes the global `$badguy` instead of `$args`, so the PvP attack penalty likely has no effect.
- The `marriedto == 1` charm bonus checks for account id 1, not the NPC partner; it looks like a mistake.
- Village names are put into SQL and travel URLs without escaping/urlencoding (names with quotes or spaces break).
