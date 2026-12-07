# Forest Fairy

`modules/fairy.php` · **Category:** Forest Specials · **Version:** 1.1 · **Author:** Eric Stevens
**Requires:** None

> **Bundled with Resurrection v1.1.0.** [Legend of the Green Dragon Resurrection](https://git.dragonroost.org/Dragonsys/legend-of-the-green-dragon-resurrection) ships its own modified copy of this module under the same version number, reworked for PHP 8.4 and its security rules. On a Resurrection server, use that copy, not this file. A fresh Resurrection install activates it by default.

## Summary
Classic forest special: a fairy asks for a gem. Giving one returns a random reward such as forest fights, gems, max hit points or a specialty use.

## What it does
- Forest event (chance 100). Choose to give a gem or not.
- **Give a gem** (if you have one), roll 1-7:
  - 1: +`fftoaward` forest fights.
  - 2-3: +2 gems (net +1).
  - 4-5: +`hptoaward` max HP (and current HP), tracked in `extrahps`.
  - 6-7: +1 specialty use/skill via `increment_specialty`.
- **Give with no gems:** the fairy gets angry and you lose 1 forest fight.
- **Don't give:** nothing happens.
- HP gain is shown as "permanently" only if `carrydk` is on (and, if `globalhp` is active, its `carrydk` too); otherwise "temporarily". At DK HP recalculation the extra HP is removed from the total; if `carrydk` is off it is also removed from carried extra HP and the counter resets.

## Settings
| Setting | Description | Default |
|---|---|---|
| carrydk | Do max hitpoints gained carry across DKs? | Yes |
| hptoaward | How many HP are given by the fairy? (1-5) | 1 |
| fftoaward | How many FFs are given by the fairy? (1-5) | 1 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| extrahps | How many extra hitpoints has the user gained? | (none) |

## Hooks
- `forest` (event hook) — chance 100.
- `hprecalc` — adjusts the max HP recalculation at dragon kill.

## Database & files
None.

## Notes
- The "no gems" penalty does not check for 0 turns, so turns can go negative.
