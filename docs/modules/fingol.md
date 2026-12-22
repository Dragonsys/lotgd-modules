# Amulet of Fingol

`classic-lotgd/fingol.php` · **Category:** Lodge · **Version:** 1.0 · **Author:** JT Traub
**Requires:** None
**Source:** lotgd-archivist/lotgd_1.x (1.0.6+classic+jt+ext/modules)

## Summary
A Hunter's Lodge item: an amulet bought with donation points that, for a few game days, gives extra forest fights and a small attack/defence buff each morning.

## What it does
- Lodge: "Buy an Amulet of Fingol (150 points)" for players without one; also listed in the Lodge's points description. With enough points the player confirms; the cost is spent and the amulet lasts a random `days` ± 2 days (at least 1, at most 12).
- Each new day while the amulet lasts:
  - +1 to 3 forest fights.
  - Buff "Amulet of Fingol" for the whole day: attack +5–10%, defence + (15 − that)%. Applies in master fights and PvP depending on the settings.
- When the days run out the amulet "vanishes as if by magic" and the player can buy another.

## Settings
| Setting | Description | Default |
|---|---|---|
| days | Average number of game days the amulet lasts (1–10) | 3 |
| cost | Amulet cost in donation points | 150 |
| trainapply | Amulet helps in master fights | Yes |
| pvpapply | Amulet helps in PvP | Yes |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| hasamulet | Player has an amulet | No |
| amuletdays | Days the player has had the amulet | 0 |
| curdays | Days the current amulet will last | 0 |

## Hooks
- `newday`: counts days, grants fights and buff, or removes the amulet.
- `pointsdesc`: description in the Lodge points list.
- `lodge`: purchase nav.

## Database & files
None.

## Notes
- The amulet does nothing until the next new day, so it has no effect on the day it is bought.
- The "Yes" step doesn't check points or ownership again and trusts the navigation that leads to it.
