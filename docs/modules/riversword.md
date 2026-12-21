# River Sword

`classic-lotgd/riversword.php` · **Category:** Forest Specials · **Version:** 1.0 · **Author:** Kara Abbott
**Requires:** None
**Source:** riversword0.zip from dragonprime-reborn.ca

## Summary
A forest event, available on days when someone has killed the dragon, where the player spots a sword in a river and trades their weapon for a "River Sword" that is a little better or a little worse.

## Resurrection compatibility
**Not planned for conversion.** A forest event that only swaps the player's weapon for one a little better or worse, and only after a dragon kill.

## What it does
- Forest event with weight `chance` (default 25), only once per player per day, and only if at least one dragon has been killed on the server today (`today` counter).
- The player can try to reach the sword (link to the module's run page) or go back to the forest.
- **Try to reach:**
  - 1 in 3: the player sneezes and drops their weapon (weapon becomes "fists" with 0 damage, half of current hitpoints lost, news line), then the text continues into the success result below.
  - Otherwise: the old weapon is lost and the new one is either "Rusty River Sword" (weapon damage -`value`, min 0) or "River Sword" (weapon damage +`value`). Default `value` is 3.
- Each sword found reduces the `today` counter by one.

## Settings
| Setting | Description | Default |
|---|---|---|
| minimum | Minimum dragon kills to find a sword (not effective) | 1 |
| today | Dragons killed today (view only) | |
| chance | Chance of the event | 25 |
| maximum | Maximum level able to find a sword (not effective) | 7 |
| value | Amount to adjust the current weapon by | 3 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| seen | Seen the event today | (empty) |

## Hooks
- `newday`: clears `seen`.
- `newday-runonce`: resets `today` to 0.
- `dragonkilltext`: adds 1 to `today`.
- Event hook `forest`: `riversword_chance()`.

## Database & files
Updates `module_settings` directly to reset `today`.

## Notes
- The level and dragon-kill checks use `$u`, which is never defined in the chance function, so `minimum` and `maximum` have no effect (and the dragon-kill test is reversed anyway).
- Case 1 has no `break`, so the "dropped weapon" result falls through into the success result; the player ends up with a River Sword based on 0 damage.
- Only `weapondmg` is changed; `attack` is not adjusted to match, so the weapon change does not affect combat until the attack stat is recalculated elsewhere.
