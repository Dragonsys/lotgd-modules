# Troll Bridge

`classic-lotgd/trollbridge.php` · **Category:** Travel Specials · **Version:** 1.0 · **Author:** Sneakabout
**Requires:** `racetroll` 1.0 (by Eric Stevens)

## Summary
A travel event on the road to or from the troll village: a hungry troll under a bridge that the player must talk past, trick, flee from, or fight. Losing the fight or a bad jump kills the player.

## What it does
- Travel event (chance 40). The player can cross the bridge or return to their current village.
- If neither the player's location nor the destination city is the `racetroll` village, the crossing is uneventful.
- Otherwise the troll appears:
  - Trolls (if `liketrolls`): friendly chat, safe passage.
  - Elves (if `hateelves`): immediate fight.
  - Everyone else chooses a line:
    - **Too scrawny**: passes if (max HP - level x 10) < random 10-100, else fight.
    - **Too beautiful**: passes only if charm < random 1-2 (practically only at 0 or 1 charm), else fight.
    - **Taste bad**: random roll, +1 for elves, -1 for dwarves/trolls; passes on 3 or less, else fight.
    - **Look, a goat!**: 1 in 3 to escape, else fight.
    - **Jump off the bridge**: 2 in 7 death (lose all gold, -10% experience, news); otherwise survive with HP halved.
    - **Fight**.
- **Fight**: "Gigantic Troll", level +2, attack 1.2x and defense 0.5x the player's, HP 4x the player's max HP. The player wins as soon as the troll is below 2x the player's max HP (it falls off the bridge): +1-3% experience, HP floored at 1. **Defeat**: death, all gold lost, -10% experience, news item.

## Settings
| Setting | Description | Default |
|---|---|---|
| liketrolls | Does the troll like other trolls? | Yes |
| hateelves | Does the troll attack elves on sight? | Yes |

## Player preferences
None.

## Hooks
- `travel` (event hook, chance 40): the bridge.

## Database & files
None.

## Notes
- The "taste" roll calls `e_rand("1,5")` with a single string instead of `e_rand(1,5)`, so the roll is not the intended 1-5 range.
- `trollbridge_dohook` and `trollbridge_run` are empty.
