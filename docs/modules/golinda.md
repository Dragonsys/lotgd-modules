# Golinda

`classic-lotgd/golinda.php` · **Category:** Lodge · **Version:** 1.1 · **Author:** JT Traub, slightly modified by Christian Rutsch
**Requires:** None

## Summary
A Hunter's Lodge perk: for a daily donation-point fee, players can use Golinda, a healer charging a fraction of the normal healer's price, from the Lodge and (once paid) from the forest.

## Resurrection compatibility
**Not planned for conversion.** I'm leaving Golinda out of the conversion.

## What it does
- Lodge nav: "Visit Golinda (N points)" or "(already paid)". The receptionist turns you away if you have fewer available donation points than the fee and haven't paid today.
- Healing cost = (ln(level) × missing HP + ln(level) × 10) × `healmultiply` hook factor × `costpercent` (default 50%). Options: complete healing or 90%…10% partial doses.
- The first purchase each day charges `points` (default 50) donation points; later visits that day are free of points.
- Once paid, a "Visit Golinda (already paid)" link appears in the forest Heal section; optionally the normal healer link is hidden there.
- Refunds points spent on an older version of Golinda (`donationconfig['healer']`) automatically when visiting the Lodge or Golinda.
- Adds a line to the Lodge points description page.

## Settings
| Setting | Description | Default |
|---|---|---|
| points | Points needed to see Golinda during a day | 50 |
| costpercent | Golinda's price as % of the normal healing cost | 50 |
| blockhealer | Block the healer nav in the forest if Golinda is available | No |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| paidtoday | Has user already paid donation points today | No |

## Hooks
- `lodge` — legacy refund and the Golinda nav.
- `newday` — resets `paidtoday`.
- `pointsdesc` — describes the perk on the points page.
- `forest` — Golinda link (and optional healer block) once paid.

## Database & files
None.

## Notes
- Hardening: `op=buy` doesn't re-check available donation points; it relies on the receptionist step (which checks) being the only way to reach the healer.
- Hardening: `pct` is read from the query string without range validation. Only the offered values (10–100) can be requested, because core checks the full URL against the allowed navs.
- The "Complete Healing" link omits `&from=`, so after buying from the forest the return link goes to the Lodge.
- The `download` URL is misspelled ("htpp://").
