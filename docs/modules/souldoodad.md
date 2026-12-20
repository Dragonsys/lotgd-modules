# Soul Doodads

`classic-lotgd/souldoodad.php` · **Category:** Graveyard · **Version:** 1.0.0 · **Author:** Simon Welsh, idea by Elessa
**Requires:** None
**Source:** souldoodad.tar.gz from dragonprime-reborn.ca

## Summary
A graveyard "gem" equivalent: dead players sometimes find doodads when they win graveyard torments, and can trade them to the death overlord for extra torments. Includes a Hall of Fame list.

## What it does
- After a graveyard victory, players below level 15 have the normal forest gem chance (`forestgemchance`, adjusted by `alter-gemchance`) to find a doodad.
- In the Mausoleum's favours menu, players with at least `extrafightcost` doodads (default 5) get **Extra torment**: costs the doodads and gives +1 graveyard fight.
- Dead players see their doodad count in the stats.
- **HoF:** "Doodads" ranking (if `hof`), 50 per page, with the viewer's rough percentile.

## Settings
| Setting | Description | Default |
|---|---|---|
| extrafightcost | Doodads per extra torment | 5 |
| hof | Display a HoF | 1 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| doodads | Doodads on hand | 0 |

## Hooks
- `battle-victory`: doodad find in graveyard fights.
- `ramiusfavors`: Extra torment link.
- `charstats`: doodad count while dead.
- `footer-hof`: HoF link.

## Database & files
Reads `accounts` and `module_userprefs` for the HoF. Helper files `modules/souldoodad/run_hof.php` and `modules/souldoodad/display_table.php` (a copied core HoF table function). `modules/souldoodad/souldoodad.tar_x/` is a duplicate extracted copy of the same two files and can be ignored.

## Notes
- **Bug:** in `battle-victory` the hook's `$args` is overwritten with the result of the `alter-gemchance` hook, so the battle-victory arguments passed on to later modules are replaced by `array('chance'=>...)` on graveyard wins.
- **Bug:** the HoF "Best"/"Worst" sorting and page links point to `runmodule.php?module=minesweeper`, a copy-paste leftover, so they do not work.
- The HoF sorts the pref value as text, so e.g. 10 sorts below 9.
- The run page's "buy" step re-checks the doodad count, which is good.
- `display_table()` is a global function name, guarded by `function_exists`.
