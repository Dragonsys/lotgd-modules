# Gold Mine

`modules/goldmine.php` · **Category:** Forest Specials · **Version:** 1.0 · **Author:** Ville Valtokari
**Requires:** None (death odds come from race modules via the `raceminedeath` hook)

> **Bundled with Resurrection v1.1.0.** [Legend of the Green Dragon Resurrection](https://git.dragonroost.org/Dragonsys/legend-of-the-green-dragon-resurrection) ships its own modified copy of this module under the same version number, reworked for PHP 8.4 and its security rules. On a Resurrection server, use that copy, not this file. A fresh Resurrection install activates it by default.

## Summary
Forest special event where the player can spend a forest fight digging in an abandoned mine for gold and gems, with a small chance of a deadly cave-in. Mounts can be configured to enter the mine, die in it, or rescue the player.

## What it does
The player chooses to mine (costs 1 forest fight; refused if no turns left) or leave. A d20 roll:
- 1–5 (25%): nothing found.
- 6–10 (25%): gold, level×5 to level×20.
- 11–15 (25%): gems, 1 to round(level/7)+1.
- 16–18 (15%): "mother lode", level×10 to level×40 gold and 1 to round(level/3)+1 gems.
- 19–20 (10%): cave-in. Death chance is supplied by race modules through `raceminedeath` (`chance`, plus an optional `racesave` message); with no race value the player always survives. A mount allowed in the mine may save the player (`saveplayer` %).
  - **Died:** player killed, gains 10% experience, loses `percentgoldloss`% gold and `percentgemloss`% gems (both default 0). The mount may die too (`dieinmine` %), removing it and its buff. News posted.
  - **Survived:** all remaining forest fights for the day are lost (no fight is deducted on this branch otherwise).

Mounts: a mount enters the mine only with its `entermine` % chance (default 0, so always tethered), and is additionally auto-tethered `alwaystether`% of the time. A tethered mount cannot die or save you. Custom tether/death/save messages can be set per mount.

## Settings
| Setting | Description | Default |
|---|---|---|
| alwaystether | Chance the player will tether their mount automatically (%) | 10 |
| percentgemloss | Percentage of gems lost on death in mine | 0 |
| percentgoldloss | Percentage of gold lost on death in mine | 0 |

## Player preferences
None.

**Mount preferences (prefs-mounts):**
| Preference | Description | Default |
|---|---|---|
| entermine | Chance of entering mine (%) | 0 |
| dieinmine | Chance of dying in the mine (%) | 0 |
| saveplayer | Chance of saving player in mine (%) | 0 |
| tethermsg | Message when mount is tethered | (empty) |
| deathmsg | Message when mount dies | (empty) |
| savemsg | Message when mount saves player | (empty) |

## Hooks
- Event hook `forest` (chance 100).
- Calls `modulehook("raceminedeath")` for race-based death chance.

## Database & files
No tables. On install, migrates old `mine_*` columns from the `mounts` table into module object prefs and drops those columns.

## Notes
- Without a race module answering `raceminedeath`, the cave-in is never fatal.
- Gold/gem loss percentages are taken after the "you have been buried" text, using current totals.
