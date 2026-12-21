# The Dragon Attacks

`classic-lotgd/dragonattack.php` · **Category:** Forest Specials · **Version:** 1.0 · **Author:** JT Traub
**Requires:** None

## Summary
Pushes players who linger at level 15 into fighting the Green Dragon: after a grace period, the dragon can swoop down in the forest or while travelling and carry them to its cave.

## Resurrection compatibility
**Not planned for conversion.** A clean-room rewrite replaces it, so the conversion is withdrawn. Replaced by [The Dragon Hunts](dragonhunt.md) (`dragonhunt`), a new module that warns players first and then has the dragon swoop down and carry them to its cave.

## What it does
- Counts new days spent at level 15 (`dayspast`; reset to 0 on any new day the player is not level 15).
- Once a level 15 player has spent at least `daysfree` days at that level, this forest/travel event has chance 100. The dragon grabs the player and the only nav is "Attack the Dragon" (the normal dragon fight, skipping its intro).
- If the player loses that dragon fight, the special-event flag is cleared so they are not sent back to the event.

## Settings
| Setting | Description | Default |
|---|---|---|
| daysfree | Days until player is a potential victim | 2 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| dayspast | Days since user hit level 15 | 0 |

## Hooks
- `forest` and `travel` (event hooks) — chance 100 for eligible level 15 players, else 0.
- `newday` — updates the `dayspast` counter.
- `battle-defeat` — clears `specialinc` after losing the dragon fight.

## Database & files
None.
