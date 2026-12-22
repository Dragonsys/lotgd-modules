# Rasse - Echse

`classic-lotgd/racesaur.php` · **Category:** Races · **Version:** 08082004ger · **Author:** anpera, based on code by JT Traub
**Requires:** None (the village needs `cities`)
**Source:** Races__racesaur-098pre2-ger.zip from dragonprime-reborn.ca

## Summary
An old (0.9.8-era) German-language lizard-folk race ("Echse", from LoGD ext GER) with its own underground cave city, Zachazzas, and a "Zoo" stable. Its only bonus is +1 permanent max HP.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. `racesaur` is a new playable race, and Resurrection refuses to start a new day for anyone who has chosen it. The module sets `accounts.race` via `chooserace`/`setrace` to a race outside the bundled set, and `resurrection_newday_validate()` throws "Invalid bundled identity" at `lib/newday_daily.php:96-97` (Resurrection v1.1.0 source) unless the race is Human, Elf, Dwarf or Troll.

## What it does
- **Race choice:** always offered (German text about hatching from an egg in a hole in the wasteland). Race name stored as "Echse". Sets the `cities` home city and moves the player there.
- **Setrace:** +1 max hit point each time the race is chosen.
- **New day:** only checks the home city again, and there is no buff.
- **Mine:** `minedeathchance`% (default 80).
- **Character stats:** "Rasse: Echse".
- **Village (with `cities`):** cave-city description, body-temperature clock for Echsen (activity-based clock for others), "zischt" (hisses) say line, navs renamed "Kämpferhöhle", "Markthöhle", "Gemeinschaft"; chat section `village-Echse`; stables unblocked and re-themed as a "Zoo" (all stable texts in German).
- **Travel:** standard safer/more dangerous and superuser links (not translated).

## Settings
| Setting | Description | Default |
|---|---|---|
| villagename | Name of the lizard city | Zachazzas |
| minedeathchance | Chance for Echsen to die in the mine (0-100) | 80 |

## Player preferences
None.

## Hooks
- `chooserace`, `setrace` — selection, +1 max HP, home city.
- `newday` — home-city check.
- `charstats`, `raceminedeath`.
- `villagetext`, `travel`, `validlocation`, `moderate`, `changesetting` — the village.
- `stabletext`, `stablelocs` — the Zoo.

## Database & files
No tables.

## Notes
- **Odd top-level code:** the whole file is wrapped in `if ($_GET['op']=="download") { echo join("", file("racesaur.php")); } else { ...functions... }`. When the module is loaded during any request with `op=download`, it tries to print a file named `racesaur.php` relative to the current directory and none of the module functions get defined, so the hook call fails. If the web server lets `modules/racesaur.php?op=download` be requested directly, it prints the module's own source. Remove this wrapper.
- Uninstall does nothing: players keep the race "Echse" and stay in the city.
- `validlocation` sets the city to `1` instead of a commentary section name (pre-1.0 format).
- `changesetting` reacts to any module's `villagename` change; SQL and travel URLs use the name unescaped/unencoded.
- No `racenames` hook. German text is stored in ISO-8859-1; the version string is not numeric.
