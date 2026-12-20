# The Graveyard Clock

`classic-lotgd/graveclock.php` · **Category:** Graveyard · **Version:** 1.0 · **Author:** CortalUX
**Requires:** None
**Source:** graveclock.zip from dragonprime-reborn.ca

## Summary
Meant to show dead players, in the graveyard description, how long until the next game day. As written it never displays anything because of a pref-name mismatch.

## Resurrection compatibility
**Not planned for conversion.** The game already shows the time to the next new day in the page footer.

## What it does
- Intended: in the graveyard description, show `newDayStr` with the real time remaining to the next new day (e.g. "5h, 12m, 03s (real time)").
- Actual: the hook checks pref `showTime`, but the declared pref is `user_showTime`, so the condition is never true and nothing is shown.

## Settings
| Setting | Description | Default |
|---|---|---|
| newDay | Show the time till new day | Yes |
| newDayStr | Text, with `%s` where the time goes | `@A sinister demon hangs upon the door, chanting that the new day and freedom is in `$%s |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| user_showTime | See time till next new day in the Graveyard | Yes |

## Hooks
- `graveyard-desc`: (would) print the countdown.

## Database & files
None. Readme: `modules/graveclock/readme.txt`.

## Notes
- Bug: `get_module_pref("showTime")` should be `user_showTime`; the module is effectively inert.
- The `newDay` setting is never read.
- The countdown is formatted with `date()` on a number of seconds, which is only correct when the server timezone is UTC and the remaining time is under 24 hours.
