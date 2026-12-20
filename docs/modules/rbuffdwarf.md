# Gold Fever

`classic-lotgd/rbuffdwarf.php` · **Category:** Racial Buff · **Version:** 1.0 · **Author:** Jason Tomlinson
**Requires:** None
**Source:** rbuffdwarf.zip from dragonprime-reborn.ca

## Summary
A racial bonus (intended for Dwarves) that raises the player's maximum hit points according to the gold they carry. Losing gold lowers max HP again, and if that drops the player to 0 HP they die of "gold fever". It edits the permanent `maxhitpoints` value directly, which causes drift (see Notes).

## What it does
- Applies only to players whose race equals `availablerace` (default Dwarf).
- On every page that fires one of its hooks (forest, village, travel, village text, lumberyard, lost ruins, quarry), it computes bonus HP = round(gold / `goldperhp`) (default 1 per 100 gold), and adds the difference from the previously applied bonus to both max HP and current HP. A message says whether "your insane passion for gold" increased or decreased your fortitude. A display-only buff "Gold Fever (+N Max Hp's)" shows the current bonus.
- **Gold fever death:** if current HP ends at 0 or below after the adjustment, the player dies, loses all gold and `feverloss`% (default 15) of experience. The next Shades visit explains why.

## Settings
| Setting | Description | Default |
|---|---|---|
| goldperhp | Amount of gold per max HP gained | 100 |
| feverloss | XP % loss for gold fever | 15 |
| availablerace | Which race | Dwarf |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| hpgained | Hit points currently granted by Gold Fever | 0 |
| goldfeverdeath | Died from Gold Fever? | 0 |

## Hooks
- `forest`, `village`, `villagetext`, `travel`, `lumberyard`, `lostruins`, `quarry` — recalculate the bonus.
- `shades` — death explanation.

## Database & files
None.

## Notes
- **Max HP drift:** the bonus is written into `maxhitpoints` itself. A dragon kill rebuilds max HP without the bonus, but `hpgained` is not reset, so the next recalculation subtracts the old bonus a second time. Other hprecalc-based modules and the healer may also be affected.
- **Exploit:** carrying gold (e.g. withdrawing from the bank before fighting and depositing after) gives large temporary HP for free; the bonus is unbounded.
- The `switch` uses `case ($hookname):`, which matches every hook.
- In the Shades message `$xpsetting` is undefined, so the percent is blank. `$feverdeath` is undefined when not dying (notice).
- `availablerace` is declared as `float` even though it holds a race name.
