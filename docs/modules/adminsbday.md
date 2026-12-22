# SysAdmin's Birth Day Gifts module

`classic-lotgd/adminsbday.php` · **Category:** General · **Version:** 1.0 · **Author:** Daniel Kalchev
**Requires:** None
**Source:** Module Packs__modules_all.zip from dragonprime-reborn.ca

## Summary
On one set date each year (the admin's birthday), every player gets a one-time gift of donation points, gems and gold.

## Resurrection compatibility
**Not planned for conversion.** It only does anything on one date a year, and I'm not offering holiday or seasonal modules on Resurrection Enhanced.

## What it does
- On a new day or a village visit on the date `date` (mm-dd, server time), a player who has not had the gift gets `givepoints` donation points, `givegems` gems and `givegold` gold. Each part is logged.
- After that `gotgift` is set to 1.

## Settings
| Setting | Description | Default |
|---|---|---|
| date | Holiday date (mm-dd) | 12-14 |
| givepoints | Donation points to give | 500 |
| givegems | Gems to give | 50 |
| givegold | Gold to give | 5000 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| gotgift | Player has received the gifts | 0 |

## Hooks
- `newday`, `village`: give the gift on the day.

## Database & files
None.

## Notes
- `gotgift` is never reset, so each player gets the gift only once ever, not once a year. You would need to clear it by hand.
- Leftover `debug()` calls print the dates for superusers.
