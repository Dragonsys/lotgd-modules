# Holiday - Thanksgiving

`classic-lotgd/holiday_thanksgiving.php` · **Category:** Holiday Texts · **Version:** 20051123 · **Author:** Sixf00t4
**Requires:** None
**Source:** holiday_thanksgiving.zip from dragonprime-reborn.ca

## Summary
A holiday text filter that swaps game words for Thanksgiving jokes on one day (default November 24). Uses `split()`, so it crashes on PHP 7 and later.

## Resurrection compatibility
**Not planned for conversion.** I decided not to offer holiday modules such as this Thanksgiving filter on Resurrection Enhanced.

## What it does
On the activation date (server date), text passed through the core `holiday` hook is rewritten, for example:
- Dragon / Green Dragon → Turkey / Fat Turkey, Forest → Place of Thanks, Village and the capital's name → Plymouth Rock, Bank → Squanto's TeePee, inn → cornucopia, garden → dining table;
- ale → cranberry juice, hi/hello → gobble gobble, kill/Slay → harvest, farmboy/farmgirl → Pilgrim;
- MightyE, Bluspring and Merick get Pilgrim/Wampanoag names; Fists → Turkey baster;
- "Gobble." is added after every sentence and "gobble gobble," after every comma.

Players can opt out with a preference.

## Settings
| Setting | Description | Default |
|---|---|---|
| activate | Activation date (mm-dd) | 11-24 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| user_ignore | Ignore Thanksgiving holiday text | No |

## Hooks
- `holiday`: rewrites the output text on the activation date.

## Database & files
None.

## Notes
- `split()` was removed in PHP 7; with this module active every page fails with a fatal error on PHP 7+. Replace with `explode()`.
- US Thanksgiving moves each year; the date must be updated manually.
- The village name is inserted into a regular expression unescaped, so names with regex characters cause errors. Plain `str_replace("kill", ...)` also changes words like "skill".
