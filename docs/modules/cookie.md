# Thalia's Cookie Stand

`classic-lotgd/cookie.php` · **Category:** Village Specials · **Version:** 1.1 · **Author:** Chris Vorndran
**Requires:** None
**Source:** cookie.zip from dragonprime-reborn.ca

## Summary
A village event where Thalia offers a free cookie sample, with a small random good or bad result. Once per day.

## What it does
- **Village event** (chance 50, 0 after the player has had a cookie today): accept or decline the sample.
- **Accepting** gives one of five results at random:
  - Lose 1–3 charm.
  - Lose 1–4 hit points.
  - Lose 1–100 gold, or a gem if the player has less gold than that, or gain 1 charm if they have neither.
  - Gain 1–3 forest fights.
  - Gain 1–3 charm.
- New day resets the daily flag.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| count | Has user had a cookie today? | 0 |

## Hooks
- `newday`: resets `count`.
- Event hook `village` (chance 50 until used).

## Database & files
None.

## Notes
- The cookie flavour is picked with `e_rand(1,5)` from a 0-indexed list, so one time in five the flavour is blank.
- The hit point loss can leave the player on 0 hit points (only negative values are raised to 1).
