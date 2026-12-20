# Day Randomizer

`classic-lotgd/dayrandomizer.php` · **Category:** Administrative · **Version:** 1.0 · **Author:** DaveS
**Requires:** None
**Source:** dayrandomizer.zip from dragonprime-reborn.ca

## Summary
Occasionally changes the server's game-days-per-real-day setting at random, so some real days have more or fewer game days than usual.

## What it does
- Once per game day (`newday-runonce`), with a 1-in-`random` chance (Never, 1/20, 1/10, 1/4, 1/2, Always), the core `daysperday` setting is set to a random value between `shortday` and `longday`; otherwise it is reset to `standardday`.
- When `daysperday` differs from `standardday`, players see "A strange power causes the length of a day to change." at their new day.

## Settings
| Setting | Description | Default |
|---|---|---|
| shortday | "Most number of days per day" (one end of the random range, 1–12) | 4 |
| longday | "Fewest number of days per day" (other end of the range, 1–12) | 4 |
| random | Chance of the day being randomized | 4 (Common, 1 in 4) |
| standardday | Usual number of days per day | 4 |

## Player preferences
None.

## Hooks
- `newday-runonce` – picks the next day length.
- `newday` – shows the notice.

## Database & files
None. Overwrites the core game setting `daysperday`.

## Notes
- With the defaults (both ends 4) nothing ever changes; set `shortday` and `longday` to different values.
- The labels of `shortday` and `longday` are swapped relative to their names; the order does not matter since the random range accepts either.
- The module overwrites `daysperday` every game day, so changes to that core setting must be made here (`standardday`) instead.
