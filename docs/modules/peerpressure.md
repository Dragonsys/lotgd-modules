# Peer Pressure

`classic-lotgd/peerpressure.php` · **Category:** Village Specials · **Version:** 1.1 · **Author:** Red Yates
**Requires:** None (uses `dragonplace` if active)

## Summary
Pushes players who sit at level 15 too long into fighting the Green Dragon: villagers carry them to the dragon's cave and give them a small combat buff.

## What it does
- Counts game days spent at level 15 (`dayspast`, reset to 0 on any new day not at level 15).
- Once `dayspast` reaches `daysfree` (default 2), the village event has chance 100 for that player.
- The event posts a news item, carries the player to the dragon cave and leaves only "Enter the cave" (to `dragonplace` if active, otherwise `dragon.php`). If forest locations are reported by other modules, the player may be moved to a random one of those towns.
- It runs `checkday()` and applies "Heroic Valor" for 20 rounds with attack and defence ×(1 + dayspast/100).
- If the player loses the dragon fight, the special is cleared so they are not sent back.

## Settings
| Setting | Description | Default |
|---|---|---|
| daysfree | Days at level 15 until the player is a potential victim | 2 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| dayspast | Days since user hit level 15 | 0 |

## Hooks
- `newday` — counts days at level 15.
- `battle-defeat` — clears the special after a dragon loss.
- Event hook `village` — chance 100 when the player qualifies, else 0.

## Database & files
None.

## Notes
- Location check bug: `validforestloc` returns town names as keys, but the module compares the player's location against the values (e.g. `village-dwarf`). So when any forest towns are registered, the player is always moved to a random one of them, which may not be where they were.
- The player cannot decline; the only nav is into the cave.
