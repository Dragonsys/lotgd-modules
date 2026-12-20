# Healer Discount

`classic-lotgd/healerdiscount.php` · **Category:** Lodge · **Version:** 1.0 · **Author:** Billie Kennedy
**Requires:** None
**Source:** healerdiscount.zip from dragonprime-reborn.ca

## Summary
A Hunter's Lodge item: spend donation points for a wooden token that gives a percentage discount at the healer for a number of game days.

## What it does
- Lodge link "Healing Discount (N points)". Confirming costs `cost` donation points (default 50) and adds `days` (default 5) to the player's remaining discount days; buying again stacks the days.
- While days remain, the healer gives `discount`% off (default 5%) and mentions the token.
- Each new day uses up one day, with a message when the token is used up.
- Shows "A small wooden nickle" in the backpack while active, and a line in the Lodge points description.

## Settings
| Setting | Description | Default |
|---|---|---|
| discount | Percent discount on healing | 5 |
| days | Days of discount per purchase | 5 |
| cost | Cost in donation points | 50 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| daysleft | Discount days remaining | 0 |

## Hooks
- `healmultiply`: applies the discount to the heal cost.
- `lodge`: purchase link.
- `pointsdesc`: Lodge price list entry.
- `newday`: counts down days.
- `backpack`: shows the token (needs a module that provides this hook).

## Database & files
None.

## Notes
Small and straightforward; the point balance is re-checked on purchase.
