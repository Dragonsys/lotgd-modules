# Village Thief

`classic-lotgd/villagethief.php` · **Category:** Village Specials · **Version:** 1.2 · **Author:** Eth
**Requires:** None
**Source:** villagethief.zip from dragonprime-reborn.ca

## Summary
A once-per-day village event where the player is jostled by a stranger (children, a passer-by, a pretty stranger) and may find their money pouch lighter afterwards.

## What it does
- Village event with chance `villagechance` (default 50), at most once per day.
- One of five short scenes is shown, then the theft roll (1 in 3 each):
  - Lose 1 to `goldloss` % (default up to 75%) of gold on hand, if the player has any.
  - Lose 1 to `gemsloss` gems (default up to 5), if the player has at least that many.
  - Nothing is stolen.
- The player stays in the village; there are no choices.

## Settings
| Setting | Description | Default |
|---|---|---|
| villagechance | Chance of seeing the thief in the village | 50 |
| goldloss | Max percentage of gold lost | 75 |
| gemsloss | Max gems lost | 5 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| seenthief | Seen the thief today | 0 |

## Hooks
- `newday`: resets `seenthief`.
- Event hook `village` (uses `villagethief_test()`).

## Database & files
None.

## Notes
- `case village:` uses a bare word instead of a string. PHP 7 treats it as `"village"` with a warning; PHP 8 throws an error, so the event breaks there.
- The "attractive stranger" text uses "fellow" for female players and "lass" for male players.
