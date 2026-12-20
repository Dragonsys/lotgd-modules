# Brothers in Arms

`classic-lotgd/brother.php` · **Category:** Forest Specials · **Version:** 1.1 · **Author:** Chris Vorndran
**Requires:** None
**Source:** brother.zip from dragonprime-reborn.ca

## Summary
Forest event where an old wandering warrior challenges the player to chess. Outcomes range from full healing or an attack buff to robbery and, 1 time in 8, instant death.

## What it does
- Forest special event (weight 100). Choices: "Play the Game" or "Kindly Decline" (a rock to the head, -1 experience).
- Playing rolls 1–8:
  1. Win: hitpoints restored to maximum.
  2. / 4. / 6. Win: "Wandering Warrior" buff for 20 rounds with attack ×1.05, ×1.15 or ×1.25 (adds 10 rounds if the buff already exists).
  3. Lose: robbed of `mingold`–`maxgold` gold (default 10–50).
  5. Stalemate: lose hitpoints equal to your level.
  7. Win too fast: he slams you into a tree – the player dies (news entry, link to the Shades).
  8. Cops raid him: gain `mingold`–`maxgold` gold.

## Settings
| Setting | Description | Default |
|---|---|---|
| mingold | Minimum gold to lose/gain | 10 |
| maxgold | Maximum gold to lose/gain | 50 |

## Player preferences
None.

## Hooks
- Event hook `forest` (chance 100).

## Database & files
None.

## Notes
- The robbery check `gold >= gold - $gold` is always true, so the player is always robbed of gold, even into negative gold. The gem and charm branches are unreachable (and the gem branch would decrement a non-existent `gem` field).
- The stalemate HP loss can leave the player at 0 or below without killing them properly.
- A 12.5% chance of death with no warning is harsh for a casual event.
