# Donation-Driven Extended Play

`improbable-island/modules/donationextend.php` · **Category:** Improbable · **Version:** 2010-03-07 · **Author:** Dan Hall
**Requires:** staminasystem (Improbable Island)
**Source:** lotgd-archivist/Improbable-Island

## Summary
Improbable Island's donation meter. Donations fill a "kitty" that drains over time; while it is above set thresholds, every player gets bonus Stamina at each new day. Needs the Island's staminasystem and a footer template with a PayPal slot.

## What it does
- **Donation hook**: adds the donated amount (cents) to the `kitty` setting and records the donor's name as `lastdonator`, or "Anonymous" if the donor set `user_shy`.
- **Every page footer**: drains the kitty by `extend1cost / 8640` (one ten-second share of the daily cost) when more than 10 seconds have passed since the last tick, then draws a meter into the PayPal area of the footer (`paypal_extras` if the template has that placeholder, otherwise `paypal`):
  - Below `extend1cost`: a fading bar with "$X more (about … per player) for Extended Play", or "The kitty is empty!" with a donation plea for logged-in players.
  - Between the two thresholds: "Extended Play active!" with a bar towards Special Extend.
  - Above `extend2cost`: "Special Extend active!" and an estimate of when it expires.
- **Stamina new day** (`stamina-newday`): if the kitty is at least `extend1cost`, every player gets `extend1amt` Stamina (default 50,000); above `extend2cost` they also get `extend2amt` (default 100,000). Players with any donation points get double.
- **Popup page** (`runmodule.php?module=donationextend`): a long explanation of Extended Play written by the Island's admin.

## Settings
| Setting | Description | Default |
|---|---|---|
| extend1cost | Cents a day for first Extend | 15000 |
| extend1amt | Stamina boost for first Extend | 50000 |
| extend2cost | Cents a day for second Extend | 25000 |
| extend2amt | Stamina boost for second Extend | 100000 |
| kitty | Cents in the kitty | 0 |
| lasttick | Last tick timestamp | 0 |
| lastdonator | Name of last donator | (empty) |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| user_shy | Hide name as last donator | 0 |

## Hooks
- `donation`: adds to the kitty and records the donor.
- `everyfooter`: drains the kitty and renders the meter.
- `stamina-newday` (staminasystem hook): grants the Stamina bonus via `addstamina()`.

## Database & files
No tables; uses settings and reads `accounts` (donor name, count of unlocked accounts, both cached). Uses `lib/bars.php` (`simplebar`, `fadebar`), which is an Improbable Island core file, and `modules/staminasystem/lib/lib.php`.

## Notes
- The module sets `override_forced_nav` and `allowanonymous`, but its run page only prints static text, so this is harmless.
- The drain only happens on page loads and is capped at one ten-second step per load, so with little traffic the kitty drains much more slowly than the stated daily rate.
- A leftover debug line adds a "Misc: testing testing woohoo!" entry to the stat bar on every page.
- The per-player hint is inverted: when more than $1 per player is needed it is shown in cents, otherwise in dollars. It divides by the player count with no zero check.
- The donor name query uses one fixed cache key for 5 minutes, so a second donor within that time can be shown under the first donor's name.
- Stock 1.1.x has no `lib/bars.php` or `stamina-newday` hook; the meter part could be ported with small changes, the reward needs staminasystem.
