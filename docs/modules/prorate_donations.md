# Prorated Donator Points

`classic-lotgd/prorate_donations.php` · **Category:** Administrative · **Version:** 1.0 · **Author:** Eric Stevens
**Requires:** None

## Summary
Adjusts how many donator points a donation earns based on its size, to encourage fewer, larger donations (small ones earn less, large ones earn a bonus).

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. It changes donator points in the `donation_adjustments` hook. Resurrection fires that hook only when a payment transaction is credited (`resurrection_donation_credit()` in `lib/admin_authority.php`, when a transaction id is present), and its payment handling is disabled. Points staff grant by hand skip the hook, so the module never changes anything. Its `donator_point_messages` text on the Lodge would describe a rule that never applies.

## What it does
When a donation is processed, its points are multiplied by the rate of the highest range the dollar amount reaches. With defaults:

| Donation | Points awarded |
|---|---|
| under $1 | 0% |
| $1 – under $3 | 70% |
| $3 – under $5 | 90% |
| $5 – under $10 | 100% |
| $10 – under $20 | 110% |
| $20 and up | 120% |

A message recording the adjustment is added to the donation log. It also adds an explanation and the rate table to the donator points page. A range of 0 disables that tier.

## Settings
| Setting | Description | Default |
|---|---|---|
| zero_rate | Percent of points for donations below the first range | 0 |
| range_1 / rate_1 | Interval 1 starts at (dollars) / pays (percent) | 1 / 70 |
| range_2 / rate_2 | Interval 2 | 3 / 90 |
| range_3 / rate_3 | Interval 3 | 5 / 100 |
| range_4 / rate_4 | Interval 4 | 10 / 110 |
| range_5 / rate_5 | Interval 5 | 20 / 120 |

## Player preferences
None.

## Hooks
- `donation_adjustments` — rescales the points and logs a message.
- `donator_point_messages` — adds the explanation and rate list.

## Database & files
None.

## Notes
- Division by zero in the log message if a donation arrives with 0 points.
- The "no points under $X" message uses the last loop value (`range_1`) rather than the smallest active range; if `range_1` is 0 it shows the wrong figure.
- The rate list says "N points for each $1", which assumes the core default of 100 points per dollar.
- Negative amounts (reversals) use the absolute value to pick the rate.
