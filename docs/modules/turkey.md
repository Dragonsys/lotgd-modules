# Thanksgiving Feast Contest

`classic-lotgd/turkey.php` · **Category:** Village · **Version:** 1.0 · **Author:** Red Yates, modifications by Ginny
**Requires:** None
**Source:** turkey.zip from dragonprime-reborn.ca

## Summary
A seasonal village shop where players pay a small fee to cook a Thanksgiving feast and may win gold; the best result puts the player's name on a display in the village. Based on the core Pumpkin contest, but the payouts in the code are far larger than the description says.

## Resurrection compatibility
**Not planned for conversion.** This is a holiday or seasonal module, and I decided not to offer these on Resurrection Enhanced.

## What it does
- **Village** set by `turkeyloc`: "Thanksgiving Feast" link under the market section. The village description shows the current winner's feast.
- **Prepare A Feast** costs `cost` gold (default 30), `perday` tries per day (default 5). Roll 1–30:
  - 30 (1 in 30): First Prize – 500 × cost gold (15,000 by default), a 10-round +2% attack/defense buff, and the player becomes the displayed winner.
  - 21–29 (3 in 10): 300 × cost gold (9,000 by default).
  - 11–20 (1 in 3): cost refunded.
  - 1–10: nothing.
- Tries reset each new day; the location follows a rename of the capital.

## Settings
| Setting | Description | Default |
|---|---|---|
| perday | Tries at preparing a feast per day | 5 |
| cost | Cost to prepare a feast | 30 |
| turkeyloc | Village the feast is in | (empty) |
| winner | Whose feast is on display (account id) | 0 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| tries | Times prepared today | 0 |

## Hooks
- `village` – feast link in `turkeyloc`.
- `village-desc` – winner display.
- `newday` – resets tries.
- `changesetting` – follows a rename of the capital.

## Database & files
No tables; the winner's name is read from `accounts` and cached as `turkeywinner`.

## Notes
- **Balance:** the header comment says prizes are 5× and 3× the price, but the code pays 500× and 300×. With defaults the average return is about 3,200 gold per 30-gold try (around 16,000 gold a day per player). Lower the multipliers in the code or treat it as a deliberate holiday gift.
- `turkeyloc` has no default, so the link does not appear until the admin picks a village.
- The `turkeywinner` cache is never invalidated, so a new winner's name may not show until the cache expires.
