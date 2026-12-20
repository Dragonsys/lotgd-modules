# Lodge Incentives

`classic-lotgd/lodge_incentives.php` · **Category:** Lodge · **Version:** 0.0.2 · **Author:** MarcTheSlayer, idea from Rolland's Incentives module
**Requires:** None
**Source:** lodge_incentives_v0.0.2.zip from dragonprime-reborn.ca

## Summary
Adds a public "Donation Incentives" page, linked from the login page, explaining donations and listing what donator (lodge) points can buy. It can also change how many points a $1 donation is worth.

## Resurrection compatibility
**Not planned for conversion.** Explains donations and sets the points per dollar; the game takes no payment and the Lodge already explains contributor points.

## What it does
- **Login page**: "Donation Incentives" nav under Other Info (readable without logging in).
- **Main page**: explains donating, shows `points` points per $1, the referral award (core `refereraward` / `referminlevel`), and optional extra text (`incentmsg`).
- **Incentives page**: groups items by cost, each with its dollar equivalent. Items come from the `incentives` setting (one per line, `points:description`) plus anything other modules add through the `lodge_incentives` hook. Zero-cost items are hidden unless `shownil` is on. If both are empty it falls back to the core `pointsdesc` descriptions.
- **Auto-fill** (`reset`, on at install): scans active modules that hook `pointsdesc` and fills `incentives` with built-in descriptions and their cost settings for about 70 known lodge modules (races, specialties, lodgegems, lodgegold, namecolor, titlechange, etc.), plus two creature-naming lines. It then turns `reset` off. The readme suggests saving each module's settings first if some are missed.
- **Donations**: on `donation_adjustments` it sets awarded points to amount × `points` and adds a thank-you message (`thanksmsg`, with %N, %P, %D). On `donator_point_messages` it replaces the Lodge's "$1 = 100 points" text with `lodgemsg`.
- Readme warning: other modules that use these hooks still assume 100 points per dollar.

## Settings
| Setting | Description | Default |
|---|---|---|
| points | Lodge points per dollar | 100 |
| lodgemsg | Replacement for the Lodge's $1 → points message (%s = points) | `7For each $1 donated; the account which makes the donation will receive %s contributor points in the game. |
| incentmsg | Extra text on the incentives page | (empty) |
| thanksmsg | Thank-you message after a donation (%N name, %P points, %D amount) | Thank you %N for donating $%D. You have been awarded %P lodge points. |
| shownil | Show items that cost no lodge points | 0 |
| incentives | Incentive list, one `points:description` per line | (filled on install) |
| reset | Refill the list with default values | 1 |

## Player preferences
None.

## Hooks
- `index` – login-page nav.
- `changesetting` – re-runs the auto-fill when `reset` is set to yes.
- `donation_adjustments` – points per dollar and thank-you message.
- `donator_point_messages` – Lodge points message.
- Provides the `lodge_incentives` hook for other modules.

## Database & files
Reads `module_settings`, `modules` and `module_hooks` for the auto-fill. Helper `modules/lodge_incentives/lodge_incentives_modules.php` holds the built-in descriptions; `modules/lodge_incentives/README.txt` has notes.

## Notes
- `$session` is not declared global in the donation hook, so `%N` in the thank-you message is always blank.
- Incentive lines without a colon cause an undefined-index notice.
- The install message misspells "Updating" as "Undating".
