# Vypera the Gainer

`classic-lotgd/vypera.php` · **Category:** Village · **Version:** 1.6 · **Author:** Chris Vorndran
**Requires:** None
**Source:** vypera.zip from dragonprime-reborn.ca

## Summary
A village shop where players trade forest turns for experience at a reduced rate, for players short on time.

## Resurrection compatibility
**Not planned for conversion.** I'm not converting this turns-for-experience shop.

## What it does
- Nav **Vypera the Gainer** under the market heading in the village set in `shoploc`, for players with at least `mindk` dragon kills.
- The player picks how many turns to give from a drop-down (0 up to turns - 1).
- Experience gained = experience of one random creature of the player's level x `mult` % (default 60%) x turns given.
- If `charge` is on, it also costs 1-3 gold per experience point (random); the trade is refused if the player cannot pay.

## Settings
| Setting | Description | Default |
|---|---|---|
| mult | Percentage of creature experience given back | 60 |
| charge | Does Vypera charge for her services | 0 |
| mindk | Minimum DK before the shop appears | 0 |
| shoploc | Where the shop appears | capital |

## Player preferences
None.

## Hooks
- `village`: shop nav.
- `changesetting`: follows a rename of the capital.

## Database & files
Reads the core `creatures` table.

## Notes
- **Security:** the POSTed `turns` value is only checked against the player's turns and passed through `abs()`; it is not converted to a whole number. A fractional value such as 0.4 gives 40% of a turn's experience while the turn count (an integer column) rounds back up, so experience can be gained repeatedly without losing turns.
- The drop-down stops at turns - 1, so the player can never trade all their turns.
- The charged debuglog line uses an undefined `$gold` instead of `$cost`.
