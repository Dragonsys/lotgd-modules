# Christmas Stocking

`classic-lotgd/stocking.php` · **Category:** Inn · **Version:** 1.3 · **Author:** Talisman and Robert
**Requires:** None

## Summary
A seasonal inn fireplace with its own chat area. In the weeks before a set holiday date it shows a countdown, hands out a small daily buff just before the day, and gives each player one stocking present on or just after the day.

## Resurrection compatibility
**Not planned for conversion.** I'm not offering holiday modules on Resurrection Enhanced, and a Christmas fireplace is exactly that.

## What it does
- Adds a fireplace line to the inn description and "Walk over to the Fireplace" under "Things to do". The fireplace page has a commentary section ("Chat around the fire", 25 lines).
- Behaviour depends on days until `date` (this calendar year):
  - 9-29 days: tree decorating and countdown; resets the player's `gotprez` flag.
  - 6-8 days: stockings going up; countdown.
  - 4-5 days: carols; countdown.
  - 2-3 days: once per game day, "EggNog Dementia" buff (15 rounds, atk/def x1.1).
  - 1 day: once per game day, "Hot Cocoa Melee" buff (same strength).
  - 0 to -2 days (the day and two days after): one present per player, 1 in 7 each: +2 forest fights, +2 gems, +200 gold, +3 gems, +300 gold, "Holiday Cheer" buff (35 rounds, atk/def x1.2), or coal (nothing). Counts presents in the `prizes` setting.
  - -3 or less: "Christmas has come and gone."
  - 30+ days: only the generic fireplace text.
- `gotbuff` resets at new day.

## Settings
| Setting | Description | Default |
|---|---|---|
| date | Date of holiday (mm-dd) | 12-25 |
| prizes | Number of stocking presents taken (view only) | 0 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| gotprez | Has the player got the gift | No |
| gotbuff | Has the player got the buff today | No |

## Hooks
- `inn-desc`: fireplace line.
- `inn`: nav link.
- `moderate`: registers the `fireplace` commentary section for moderators.
- `newday`: resets `gotbuff`.

## Database & files
None. Uses core commentary section `fireplace`. Calls a custom `fireplace` module hook on the page.

## Notes
- `gotprez` is only reset if the player visits the fireplace 9-29 days before the holiday; a player who got a present last year and skips that window gets nothing this year.
- All three buffs use the buff id `magicweak`, so they overwrite each other (and any other buff with that id).
- Text is hard-coded for Christmas even if `date` is changed.
- The date window uses the current year, so a holiday in early January would not count down across New Year.
