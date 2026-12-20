# Elite Forest

`classic-lotgd/eliteforest.php` · **Category:** Forest · **Version:** 1.0 · **Author:** ShinobiIceSlayer
**Requires:** None declared (needs the `eliteforest` hook from the Shinobi Legends `hokagevillage` module and Shinobi Legends core changes)
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
A separate high-level forest ("Elite Forest Arena") with a daily fight limit, built as a copy of core `forest.php`. As shipped it offers two boss fights against the Kyuubi (Nine-Tailed Fox) and logs every result to a table.

## Resurrection compatibility
**Not planned for conversion.** Naruto or Bleach content for a system that is not converted or not planned.

## What it does
- An "Elite Forest Arena" link is added under "Nearby Forest" wherever the `eliteforest` hook is fired (in this repo only by `hokagevillage`).
- Entry requires level 15 or at least 40 dragon kills; otherwise thorns block the way.
- Menu offers "Face Kyuubi" and "Face Kyuubi MKII" (the normal search/thrill links are commented out). Each fight costs one forest turn. After more than 3 fights in a day (`seen` > 3) the player is turned away.
- A search first rolls for forest-style special events (chance `specialchance`, using the `eliteforest` event type). Otherwise it picks creatures of the player's level range whose `creaturecategory` is in `categories` (default `elite,other`), with core multi-fight rules. Only if no creature matches does it use the boss:
  - Kyuubi: level = player level, 10,000 HP, attack 300, defense 280, 3,000 gold, 500 exp.
  - Empowered Kyuubi (MKII): level +5, 20,000 HP, attack 360, defense 330, 8,000 gold, 900 exp.
- Fights use core `battle.php`, `forestvictory()` / `forestdefeat()`, and a 1-in-3 chance to flee.
- Every victory or defeat increments `seen` and writes a row to `eliteforestlog`.

## Settings
| Setting | Description | Default |
|---|---|---|
| specialchance | Chance for special events in the elite forest | 10 |
| categories | Creature categories allowed (comma separated) | elite,other |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| seen | Fights done today | (empty) |

## Hooks
- `eliteforest`: adds the arena link.
- `newday`: resets `seen`.

Hooks it fires: `eliteforestsearch`, `soberup`, `forestfight-start`, `eliteforestfight-start`, `eliteforest-desc`, `elite`; event type `eliteforest`.

## Database & files
- Writes to table `eliteforestlog` (date, dks, hpmax, hpleft, atk, def, outcome, enemyhpleft, enemyname), which the module never creates and which is used without `db_prefix()`. Create it by hand or the inserts fail.
- `modules/eliteforest/functions.php`: the forest menu and description.
- Uses `creatures.creaturecategory`, a Shinobi Legends core column.

## Notes
- The main file does `require_once("common.php")` at load time, unusual for a module.
- `enemyname` is inserted into SQL unescaped, so a creature name with an apostrophe breaks the log insert.
- Normal (non-boss) creatures are not run through `buffbadguy()` (commented out), so they are unscaled.
- Undefined variables (`$packofmonsters` when pack monsters are off, `$extrabuff`) produce notices.
