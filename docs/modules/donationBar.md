# Donation Bar

`classic-lotgd/donationBar.php` · **Category:** Administrative · **Version:** 1.0.0 · **Author:** Stephen Kise
**Requires:** None declared (needs the `css` module for its stylesheet)
**Source:** lotgd-archivist/lotbd-modules (src)

## Summary
Shows a fund-raising progress bar next to the PayPal button on every page, filled according to the donations recorded since install against a goal you set.

## Resurrection compatibility
**Not planned for conversion.** Its bar goes into the `{paypal}` footer area, which Resurrection always empties because payments are removed, and it needs the `css` module, which is not planned.

## What it does
- Every page footer: adds a bar (150 px wide) under the `{paypal}` template slot with the `message` text above it and, optionally, "$raised / $goal".
- Each time an admin credits donation points in the user editor (core `donation_adjustments` hook), the dollar amount (points / 100) is added to `base` if positive.
- Install step: copy `modules/donationBar/css/donationBar.css` to `modules/css/donationBar.css` and enable the `css` module; without it the bar has no colours or size.

## Settings
| Setting | Description | Default |
|---|---|---|
| message | Message above the bar | Funds Goal: |
| base | Amount raised so far (view only) | 0.00 |
| goal | Goal amount | 10.00 |
| display_totals | Show the numeric totals | No |

## Player preferences
None.

## Hooks
- `css`: registers `donationBar.css`.
- `donation_adjustments`: adds credited donations to `base`.
- `everyfooter`: renders the bar into the `paypal` slot.

## Database & files
No tables. Stylesheet `modules/donationBar/css/donationBar.css` (originally served from the game's `css/` folder; the `css` module loads it from `modules/css/`).

## Notes
- `base` is view-only, so the only way to reset or correct the total is editing the setting in the database.
- A `goal` of 0 causes a division by zero.
- `goal` is an `int` setting with a decimal default.
