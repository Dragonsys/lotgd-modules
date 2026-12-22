# Holiday - Talk like a Troll day

`classic-lotgd/holiday_troll.php` · **Category:** Holiday Texts · **Version:** 1.0 · **Author:** CortalUX
**Requires:** None
**Source:** holiday_troll.zip from dragonprime-reborn.ca

## Summary
A holiday text filter that rewrites game text in "troll speak" on one day (default September 19). Uses `split()` and `eregi_replace()`, so it crashes on PHP 7 and later.

## Resurrection compatibility
**Not planned for conversion.** This is a holiday or seasonal module, and I decided not to offer these on Resurrection Enhanced.

## What it does
On the activation date (server date), text passed through the core `holiday` hook is rewritten, for example:
- "you/your" → "'oo/oor", "the" → "t'", "-ing" → "-'ng", "and" → "ahn", "is" → "ah";
- numbers one–ten → "eeny"/"miney" counting;
- gold/money → "spahkewes", gems → "Shi'nies", Forest → "Grash", "new day" → "Nu dah", admin → "fodder";
- random "ug", "ig" and "Ag" interjections (each 1 in 5 per text).

Players can opt out with a preference.

## Settings
| Setting | Description | Default |
|---|---|---|
| activate | Activation date (mm-dd) | 9-19 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| ignore | Ignore Talk Like A Troll text | No |

## Hooks
- `holiday` (registered twice, harmless): rewrites the output text on the activation date.

## Database & files
None. Readme: `modules/holiday_troll/readme.txt`.

## Notes
- `split()` and `eregi_replace()` were removed in PHP 7; with this module active every page fails with a fatal error on PHP 7+.
- The pref is named `ignore` (not `user_ignore` as in the other holiday modules); since only `user_` prefs appear in player Preferences, players cannot opt out themselves.
- `str_replace("[^`]!", ...)` treats a regex as a literal string and never matches. "seven" gives the same text as "six".
