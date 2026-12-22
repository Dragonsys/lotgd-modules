# DK DonationPoints

`classic-lotgd/dpafterdk.php` · **Category:** General · **Version:** 1.2 · **Author:** Arvex
**Requires:** None
**Source:** dpafterdk.zip from dragonprime-reborn.ca

## Summary
A German module that gives a random number of donation points for every dragon kill, with bigger amounts for veterans.

## Resurrection compatibility
**Not planned for conversion.** I'm not converting this donation points reward.

## What it does
On each dragon kill the player receives donation points and a German message ("Du erhälst auch N DonationPoints..."):
- Up to 10 DKs: 1 to `maxdp1` (20).
- 11–25 DKs: 10 to `maxdp2` (35).
- 26+ DKs: 15 to `maxdp3` (50).

## Settings
| Setting | Description | Default |
|---|---|---|
| maxdp1 | Maximum DP for up to and including 10 DKs (1–25) | 20 |
| maxdp2 | Maximum DP for 11 to 25 DKs (10–50) | 35 |
| maxdp3 | Maximum DP for more than 25 DKs (15–75) | 50 |

The minimum of each range is the lowest selectable value (1, 10, 15).

## Player preferences
None.

## Hooks
- `dragonkill` – awards the points.

## Database & files
- Helper files `modules/arvex/dpafterdk/dpafterdk_10.php`, `dpafterdk_11-25.php`, `dpafterdk_26.php` (one per DK bracket).

## Notes
- Points are added to `donation` (lifetime total), mixing with real donations.
- Message text is German only (translatable through the translation engine).
