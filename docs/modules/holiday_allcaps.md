# Holiday - ALL CAPS day

`classic-lotgd/holiday_allcaps.php` · **Category:** Holiday Texts · **Version:** 20051022 · **Author:** sixf00t4
**Requires:** None
**Source:** holiday_allcaps.zip from dragonprime-reborn.ca

## Summary
A holiday text filter that turns all game text into capital letters on one day of the year (default October 22, "Caps Lock Day"). Uses `split()`, so it crashes on PHP 7 and later.

## Resurrection compatibility
**Not planned for conversion.** This is a holiday or seasonal module, and I decided not to offer these on Resurrection Enhanced.

## What it does
- On the activation date (server date), all text passed through the core `holiday` hook is upper-cased.
- Formatting codes `` `n ``, `` `b ``, `` `c ``, `` `i ``, `` `q `` and `/me` are turned back to lower case so they still work.
- Players can opt out with a preference.

## Settings
| Setting | Description | Default |
|---|---|---|
| activate | Activation date (mm-dd) | 10-22 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| user_ignore | Ignore ALL CAPS DAY text | No |

## Hooks
- `holiday`: rewrites the output text on the activation date.

## Database & files
None.

## Notes
- `split()` was removed in PHP 7; the hook runs on every output call, so with this module active every page fails with a fatal error on PHP 7+. Replace with `explode()`.
- Only a few lowercase codes are restored; other lowercase colour codes (e.g. `` `e ``, `` `g ``, `` `t ``) become their uppercase counterparts, so colours change on that day.
