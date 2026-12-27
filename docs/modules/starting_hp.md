# Starting HP

`classic-lotgd/starting_hp.php` · **Category:** Administrative · **Version:** 1.0 · **Author:** Gary Hartzell, special thanks to Dave S and Shadow Raven
**Requires:** None
**Source:** starting_hp.zip from dragonprime-reborn.ca

## Summary
Caps a player's maximum hit points after a dragon kill, either per dragon kill or as a fixed overall limit.

## Resurrection compatibility
**Not planned for conversion.** It is a near copy of `globalhp`, and the game already sets a player's hit points after a dragon kill. I removed the converted copy.

## What it does
On each dragon kill (after the core has reset the character):
- If `perdk` > 0 and max HP exceeds `perdk` x dragon kills, max HP and current HP are set to that cap.
- If `overall` > 0 and max HP exceeds `overall`, they are set to `overall`.
- It then runs the `hprecalc` hook again and sets max HP to 10 + dkpoints + extra from the result, and fully heals the player.

## Settings
| Setting | Description | Default |
|---|---|---|
| perdk | Max HP a player can start with per DK (-1 = no limit) | -1 |
| overall | Max HP a player can start with regardless of DK (-1 = no limit) | -1 |

## Player preferences
None.

## Hooks
- `dragonkill` – applies the caps.

## Database & files
None. `modules/starting_hp/readme.txt` gives the standard install steps.

## Notes
- `$dkpoints` is never set, so the recalculation passes 0 for dkpoints and puts everything in `extra`; without other modules the result equals the capped value.
- Calling `hprecalc` a second time lets modules that adjust HP in that hook apply their change again (or undo the cap).
