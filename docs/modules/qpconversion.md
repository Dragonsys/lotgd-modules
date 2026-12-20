# Quest to Points Conversion

`classic-lotgd/qpconversion.php` · **Category:** Questhut · **Version:** 1.1 · **Author:** Billie Kennedy
**Requires:** questbasics 1.0 (XChrisX quest pack)
**Source:** qpconversion.zip from dragonprime-reborn.ca

## Summary
Lets players convert Quest points (from the questbasics quest hut) into Hunter's Lodge donation points, and optionally the reverse. The amount field is not validated, so negative numbers can be used to create points; do not enable without fixing.

## Resurrection compatibility
**Not started.** Needs the quest system (`questbasics`), which is replaced by [Quest Hall](questhall.md) (`questhall`); a conversion would switch it to Quest Hall.

## What it does
- **Quest hut** (`qpallow`, default on): "Convert to Donation Points" asks how many quest points to spend; the player gets `amount / ratio` donation points (default ratio 5). The quest-hut point list shows the offer.
- **Lodge** (`dpallow`, default off): "Convert to Quest Points" asks how many donation points to spend and gives `amount × ratio` quest points. The lodge points list shows the offer.
- The only check is that the amount is not more than the points available.

## Settings
| Setting | Description | Default |
|---|---|---|
| qpallow | Allow quest point to donation point conversion | 1 |
| ratio | Quest points per donation point | 5 |
| dpallow | Allow donation point to quest point conversion | 0 |
| lratio | Quest points received per donation point | 5 |

## Player preferences
None (uses questbasics prefs `questpoint` and `questpointspent`).

## Hooks
- `questhut`: conversion nav.
- `questhutpointsdesc`: description line in the quest hut.
- `lodge`: reverse conversion nav.
- `pointsdesc`: description line in the lodge.

## Database & files
No tables. Changes `accounts.donation` and questbasics prefs.

## Notes
- **Security:** the POST field `qp` is not checked for being positive or a whole number. In the lodge conversion a negative amount *adds* donation points (`donation -= qp`) while pushing quest points negative. In the quest-hut conversion a negative amount gives quest points for a donation-point debt, i.e. the reverse conversion even when `dpallow` is off. Fractions give fractional points.
- Quest-to-donation conversion adds to `donation` (lifetime total) rather than being a separate credit; donation-to-quest conversion subtracts from `donation` instead of adding to `donationspent`, lowering the player's recorded donation total.
- The lodge conversion uses `ratio` instead of `lratio`; the lodge description uses an undefined `$cost`, so its ratio shows blank.
- Reads `$_POST` directly; the focus script targets a non-existent `bet` element.
