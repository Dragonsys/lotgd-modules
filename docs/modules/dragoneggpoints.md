# Dragon Egg Points

`classic-lotgd/dragoneggpoints.php` · **Category:** Dragon Expansion · **Version:** 1.0 · **Author:** DaveS
**Requires:** None declared (reads `mindk` from the `dragoneggs` module; part of the Dragon Eggs expansion)
**Source:** dragoneggs0.zip from dragonprime-reborn.ca

## Summary
The currency of the Dragon Eggs expansion: players earn a Dragon Egg Point for each egg they destroy (including one per dragon kill) and can spend points at several town locations. Also adds a Hall of Fame list of egg destroyers.

## What it does
- **Earning**: every dragon kill by a player with at least `dragoneggs`'s `mindk` DKs gives +1 point (and +1 to the HoF counter). Other Dragon Eggs modules (`dragoneggs`, `djail`, etc.) also add or spend points.
- **Character stats**: "Dragon Egg Points" under Personal Info; in the village it links to an explanation page.
- **Spending** (each costs 1 point):
  - **Healer**: when hurt, "Super Heal" gives +1 permanent max HP and heals to 110% of max HP.
  - **Bank**: sell for 250 gold.
  - **Old Church** (`oldchurch` module, if it was active at install): a 15-round blessing (attack ×1.2, defence ×1.1), only for players with at least `church` + `mindk` DKs.
  - **Training master**: 1 gem, or 2 gems for the point plus 5 lodge (donation) points.
- **Hall of Fame**: "Dragon Egg Destroyers" ranking, `pp` per page.

## Settings
| Setting | Description | Default |
|---|---|---|
| pp | Listings per page in HoF | 40 |
| church | How many Green Dragon kills above the base before the church blessing is available | 5 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| dragoneggs | Number of Dragon Egg Points (spendable) | 0 |
| dragoneggshof | Number of Dragon Eggs for the HoF (lifetime) | 0 |

## Hooks
- `footer-hof` – HoF ranking link.
- `footer-healer`, `footer-bank`, `footer-train`, `footer-oldchurch` – spending navs.
- `dragonkilltext` – awards the DK point.
- `charstats` – shows the point count.

## Database & files
Reads `module_userprefs` joined with `accounts` for the HoF.

## Notes
- **Bug:** the training exchange uses `if ($op2="2")` (assignment), so choosing "Dragon Egg Point for a Gem" also gives 2 gems and charges 5 lodge points, which can push available donation points negative.
- The `footer-oldchurch` hook is only registered if `oldchurch` was active when this module was installed.
- The spending pages do not check again that the player has a point; they trust that the navs are only shown when they do.
- The explanation page reads an undeclared setting `level` (unused).
- Does not declare `dragoneggs` as a requirement even though it uses its `mindk` setting.
