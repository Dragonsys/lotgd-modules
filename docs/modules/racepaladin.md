# Race - Paladin

`classic-lotgd/racepaladin.php` · **Category:** Races · **Version:** 1.0 · **Author:** Eternal
**Requires:** `alignment` must be installed (install refuses otherwise); the village needs `cities`
**Source:** Races__racepaladin.zip from dragonprime-reborn.ca

## Summary
An alignment-based Paladin race with its own village, LightHaven: the better the player's alignment, the more daily hit points and forest fights. As written the selection link sets the race "paladin" (lowercase), so none of the race effects ever apply; if fixed, the bonuses are very large.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. New day would fail for anyone who picked this race. `racepaladin` adds the race by setting `accounts.race` through `chooserace`/`setrace`, but Resurrection only accepts Human, Elf, Dwarf and Troll: `resurrection_newday_validate()` throws "Invalid bundled identity" for the rest (`lib/newday_daily.php:96-97`, Resurrection v1.1.0 source).

## What it does
- **Race choice:** offered once the player has `mindk` dragon kills and `cost` unspent donation points (checked, not spent). The link is `setrace=paladin` while all checks compare against "Paladin".
- **Intended setrace:** sets the `cities` home city and moves the player to LightHaven.
- **Intended new day:** with `paladin = alignment + 50`:
  - if `paladin` > 0: +`paladin` hit points and +`paladin/5` forest fights (with a neutral alignment of 50 that is +100 HP and +20 turns); if `paladin` is exactly 30 an extra "Vaporize" buff gives about ×5 attack;
  - if `paladin` ≤ 0: an "Ancestry" buff with about ×2 attack.
- **PvP:** intended to raise or lower the defender's attack by `1 + floor(level/5)` depending on alignment ≥ 50.
- **Mine:** `minedeathchance`% (default 25), with a custom escape message.
- **Character stats:** "Race: Paladin". **Lodge points list:** shows the requirement when set.
- **Village (with `cities`):** sunny god-built town, "announces" say line, navs renamed "The Heavenly Gates", "Hall of Heroes", "The Pub", "Ambrosia and Ale"; chat section `village-Paladin`; standard travel links.
- Uninstall moves residents to the capital and resets Paladins to "unknown".

## Settings
| Setting | Description | Default |
|---|---|---|
| villagename | Name for the Paladin village | LightHaven |
| minedeathchance | Chance for Paladin to die in the mine (0-100) | 25 |
| mindk | Dragon kills needed before the race is available | 0 |
| cost | Donation points needed before the race is available | 0 |

## Player preferences
None.

## Hooks
- `chooserace`, `setrace` — selection and home city.
- `newday` — alignment-based HP, turns and buffs.
- `pvpadjust` — alignment-based defender adjustment.
- `charstats`, `raceminedeath`, `pointsdesc`.
- `villagetext`, `travel`, `validlocation`, `moderate`, `changesetting` — the village.

## Database & files
No tables. Reads other players' `alignment` prefs in `pvpadjust`.

## Notes
- **Bug:** the race link uses lowercase `paladin`, so chosen players get a race no module handles (no buffs, no home city). Fixing it to `$race` unlocks bonuses that are far stronger than other races (+20 turns at neutral alignment).
- `racepaladin_install()` returns nothing on success, which core may treat as a failed install.
- `pvpadjust` works on the global `$badguy` instead of `$args` and has a typo (`$baduy`), so it has no reliable effect.
- `$al` is undefined if `alignment` is inactive. The calendar schema is misspelled `modules-racepaladin`.
- No `racenames` hook. Village names unescaped in SQL and unencoded in travel URLs.
