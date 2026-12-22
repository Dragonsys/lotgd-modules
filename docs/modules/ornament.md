# Christmas Ornament Contest

`classic-lotgd/ornament.php` · **Category:** Village · **Version:** 1.0 · **Author:** Red Yates, modifications by Ginny
**Requires:** None
**Source:** ornament.zip from dragonprime-reborn.ca

## Summary
A Christmas reskin of the pumpkin-carving contest: players pay gold to make an ornament and may win gold prizes and a display spot in the village. The prize multipliers in the code are far higher than the header comment says, which turns it into a large gold source.

## Resurrection compatibility
**Not planned for conversion.** This is a holiday or seasonal module, and I decided not to offer these on Resurrection Enhanced.

## What it does
- **Village nav** "Ornament Contest" under the market heading, in every village (the location check is commented out).
- Costs `cost` gold (default 30) per attempt, `perday` attempts per day (default 5).
- Roll 1-30:
  - 30 (1 in 30): first prize - 500 x cost gold (15,000 at default), a 10-round +2% attack/defense buff, and the player becomes the displayed winner.
  - 21-29 (9 in 30): 300 x cost gold (9,000).
  - 11-20 (10 in 30): cost refunded.
  - 1-10: nothing.
- **Village description**: in the city set by `ornamentloc`, shows the current winner's name on a placard.

## Settings
| Setting | Description | Default |
|---|---|---|
| perday | Attempts per day | 5 |
| cost | Gold per attempt | 30 |
| ornamentloc | Village where the winner is displayed | (empty) |
| winner | Account id of the displayed winner | 0 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| tries | Attempts today | 0 |

## Hooks
- `village`: nav.
- `newday`: resets tries.
- `changesetting`: follows village renames.
- `village-desc`: winner placard.

## Database & files
No tables. Winner name query cached under `ornamentwinner`.

## Notes
- **Balance:** the header comment describes 5x / 3x / 1x prizes, but the code pays 500x and 300x. Expected return is about 3,200 gold per 30-gold attempt, so with default settings each player can collect roughly 16,000 gold a day. Change the multipliers (lines with `500*$cost` and `300*$cost`) before using it.
- `ornamentloc` defaults to empty, so the placard never shows until it is set.
- The winner-name cache `ornamentwinner` is never invalidated, so a new winner may not appear until the cache expires.
- Leftover pumpkin text ("applauds your sumptuous feast").
