# Druid

`classic-lotgd/druid.php` · **Category:** Forest Specials · **Version:** 1.62 · **Author:** Strider and Talisman of Legendgard / Dragonprime
**Requires:** None

## Summary
Forest special where an old druid offers a bowl of broth. Drinking or refusing it gives one of several small random effects, including a chance to gain or lose 1 max hit point.

## What it does
- Forest event (chance 100). Choose "Accept the Broth" or "Refuse the Broth".
- **Accept** (roll 1-10):
  - 1: +2 forest fights.
  - 2: +2 gems.
  - 3: +5 charm.
  - 4: +1 max HP (and +1 current HP). Tracked in pref `extrahps`.
  - 5-6: if max HP is above the base (10 x level + 5 per DK point in HP), -1 max HP; and -2 HP if you have more than 3.
  - 7: +10% experience (minimum 10).
  - 8: -2 charm if charm is above 3, else +2 charm.
  - 9: lose 70% of current HP (only if that leaves you alive; otherwise falls through to 10).
  - 10: -1 forest fight (if you have any).
- **Refuse** (roll 1-4): +5% experience (minimum 3); -2 charm if above 3; lose 10% of current HP (if that leaves you alive); or -1 forest fight.
- The max HP change is described as "permanently" only when `carrydk` is on (and, if `globalhp` is active, its `carrydk` is also on); otherwise "temporarily".
- At dragon kill HP recalculation, the extra HP is removed from the total. If `carrydk` is off they are also removed from the carried-over extra HP and the counter resets to 0.

## Settings
| Setting | Description | Default |
|---|---|---|
| carrydk | Do max hitpoints gained carry across DKs? | No |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| extrahps | How many extra max hitpoints has the user gained? | (none) |

## Hooks
- `forest` (event hook) — chance 100.
- `hprecalc` — adjusts the max HP recalculation at dragon kill.

## Database & files
None.

## Notes
- Uses `each()` on the player's dragon points (removed in PHP 8). It does not `reset()` the array first.
- Case 9 falling through to case 10 appears intentional (no `break` inside the `if`).
