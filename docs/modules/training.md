# Training

`classic-lotgd/training.php` · **Category:** Village · **Version:** 1.0 · **Author:** Kalazaar, based on a concept by Ian Major
**Requires:** None
**Source:** training.zip from dragonprime-reborn.ca

## Summary
A "Training School" where players rent a room for the day and trade forest fights for experience, meant to help with the early levels (up to about level 4).

## Resurrection compatibility
**Not planned for conversion.** I have no plans to convert the Training School.

## What it does
- Village link (under the market section) named by `name` (default "Training School") for players with at least `traindk` dragon kills.
- Renting a room costs `cost` gold (default 1000) and lasts until the next new day.
- In the room the player picks one of three exercises (`tname1`–`tname3`, flavour only). Each costs `turns` forest fights (default 5) and gives experience of (DK × 20 + current experience) divided by 3, 6, 12, 18 or 24 (random, 1 in 5 each).
- Training is refused once experience exceeds 75 × DK + 2000, or when the player has `minturns` (default 6) or fewer forest fights left.

## Settings
| Setting | Description | Default |
|---|---|---|
| name | Name of the school | Training School |
| trainloc | Where the Training School appears | capital village name |
| traindk | DKs needed to get a room | 0 |
| turns | Turns it takes to train | 5 |
| minturns | Minimum turns needed to train | 6 |
| cost | Cost to rent a room | 1000 |
| owner | Who owns the Training School (unused in text) | Tahlia |
| tname1 | First exercise | Gym Class |
| tname2 | Second exercise | Cross Country |
| tname3 | Third exercise | Wrestling |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| training | Has paid for a room today | 0 |

## Hooks
- `village` – school link.
- `newday` – clears the room rental.
- `changesetting` – follows a rename of the capital.

## Database & files
None.

## Notes
- The location check has no braces, so it only controls a `tlschema()` call; the link appears in every village, not just `trainloc`.
- Experience gained can be fractional and grows with current experience, so repeated training compounds quickly up to the cap.
- The exercise names are used directly as `op` values in the URL; names containing spaces or `&` may break the links.
- There is an unreachable `case 6` in the outcome switch.
