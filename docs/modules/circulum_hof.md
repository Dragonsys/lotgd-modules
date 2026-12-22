# Circulum in HOF

`classic-lotgd/circulum_hof.php` · **Category:** Circulum Vitae · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** circulum 1.01
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
Adds two Hall of Fame lists for the Circulum Vitae (rebirth/"Kekkei Genkai") system: players who gave up the most dragon kills and the most gems by resetting.

## Resurrection compatibility
**Not planned for conversion.** These Hall of Fame lists belong to Circulum Vitae, whose rebirth system and add-ons are all left unconverted.

## What it does
- Before a Circulum reset (`circulum-prereset`), it reads the player's current dragon kills and gems and adds them to running totals, and appends them to per-reset lists.
- Hall of Fame gets a "Kekkei Genkai" section with:
  - **Most Oro Kills Lost in Kekkei Genkai** – ranking by total dragon kills ("Oro kills", Shinobi Legends' name for dragon kills) given up.
  - **Most Gems Lost in Kekkei Genkai** – ranking by total gems given up.
- Locked accounts and accounts flagged hide-from-leaderboard are excluded. The table code is a copy of core `hof.php` display code.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| total | Total number of DKs lost due to resets | 0 |
| totalgems | Total number of gems lost due to resets | 0 |
| listdks | DKs at each reset, comma-separated | (empty) |
| listgems | Gems at each reset, comma-separated (label in code is a copy of `totalgems`) | (empty) |

## Hooks
- `hof-add` (priority 75) – adds the two HoF navs.
- `circulum-prereset` – records DKs and gems before the reset.

## Database & files
No tables of its own; reads `accounts` and `module_userprefs`.

## Notes
- Depends on the `circulum` module firing `circulum-prereset` (in `modules/circulum/func/circulum_reset.php`).
- The page title is built from an undefined `$title` variable, so the table heading is empty.
- No paging: all ranked players are listed on one page.
