# Xmas Discount on mounts (timelocked)

`classic-lotgd/xmasdiscount.php` · **Category:** Holidays|Christmas · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** None
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
Lowers the gold and gem price of mounts at the stables during a configurable date window (by default December 24–27).

## Resurrection compatibility
**Not planned for conversion.** This is a holiday or seasonal module, and I decided not to offer these on Resurrection Enhanced.

## What it does
- When the stables compute mount prices (`mount-modifycosts`), and today falls between `start` and `end`, the gold cost is reduced by `discount_gold` percent and the gem cost by `discount_gems` percent (default 25% each, rounded, never below 0), and a "Merry X-mas" discount message is printed.
- Outside the window prices are unchanged.

## Settings
| Setting | Description | Default |
|---|---|---|
| discount_gold | Discount of gold cost in percent (1–32) | 25 |
| discount_gems | Discount of gem cost in percent (1–32) | 25 |
| start | Activation start date (mm-dd) | 12-24 |
| end | Activation end date (mm-dd) | 12-27 |

The settings page notes that core buys mounts back at 66%, so the discount should stay under 34% to avoid a buy-and-sell profit.

## Player preferences
None.

## Hooks
- `mount-modifycosts` – applies the discount during the window.

## Database & files
None.

## Notes
- The date test checks month and day separately (`month` between start/end month **and** day between start/end day), so a window crossing a month boundary (e.g. 12-28 to 01-02) will never match.
- The `discount_gems` setting definition `floatrange,1,32|25` lacks the step value; the form may not render as intended.
- The discount message is printed on every call of the hook, which can show it several times on one page.
