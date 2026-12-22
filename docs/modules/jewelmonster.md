# Jewelry Monster

`classic-lotgd/jewelmonster.php` · **Category:** Forest Specials · **Version:** 1.0 · **Author:** Shannon Brown, based on tatmonster by Chris Vorndran
**Requires:** jeweler 1.0

## Summary
A forest special fight against a Gorgon-like monster that is weaker the more jewelry (from `jeweler`) the player wears. Winning gives experience; losing costs gold, possibly gems and experience, but doesn't kill.

## Resurrection compatibility
**Not planned for conversion.** The Gorgon fight is one I left out.

## What it does
- The player meets the monster (name setting, default "Gorgon") and must fight.
- Monster strength: count = jewelry pieces held (+ `grace` for low-DK players, see Notes). HP reduction = `hploss` (12) × count.
  - If count equals the player's DK count or equals 10: HP = max HP + 10 − reduction, attack/defense = player's ×1.1.
  - Otherwise: HP = max HP + 40 − reduction, attack/defense ×1.2.
  - If HP would be under 10 it becomes max HP + reduction/2. HP ×1.05 above level 9. Level = player level +1 (player level under 4: same level).
- **Win:** gain `expgain` (10%) of current experience, ×0.8 above level 9, ×1.2 below level 6, +20 at level 1. HP set to at least 1.
- **Lose:** lose 20% of gold (if over 10), 1-in-3 chance to lose 4 gems (if over 4), lose 10% of experience, left alive at 1 HP.

## Settings
| Setting | Description | Default |
|---|---|---|
| expgain | Experience multiplier | 0.1 |
| hploss | Monster HP removed per jewel item the player has | 12 |
| dk | DK threshold at or under which players get "grace" items | 8 |
| grac | Grace jewelry pieces for low-DK players | 2 |
| name | Name of Jewel Monster | Gorgon |

## Player preferences
None (reads `jeweler`'s `totalheld`).

## Hooks
- Event hook `forest` (chance 20).

## Database & files
None.

## Notes
- The setting is declared as `grac` but the code reads `grace`, so the low-DK grace bonus is always 0.
- Passes an undefined `$cl` to `output()` in the gem-loss message (harmless).
