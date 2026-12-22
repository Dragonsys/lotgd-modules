# Admin Functions from Bio

`classic-lotgd/adfuncbio.php` · **Category:** Administrative · **Version:** 0.21 · **Author:** Chris Vorndran
**Requires:** None
**Source:** adfuncbio0.zip from dragonprime-reborn.ca

## Summary
Puts three admin actions on a player's bio page: give a new day, fix navs, and kill the player. Access goes by the Edit Users flag and/or a per-player pref.

## Resurrection compatibility
**Not planned for conversion.** Its "Give a new day" action would not work on Resurrection v1.1.0 anyway: it cannot hand out a second new day in the same game day, because the core checks the `lastnewday` marker first (`resurrection_newday_eligible()` in the core's `lib/newday_daily.php`, lines 126-130). The fix-navs and kill actions would be unaffected.

## What it does
- On a bio, staff who pass the `runfrom` check get "Give Newday", "Fix Navs" and (if `hakil`) "Kill Player" under "Admin Functions".
  - `runfrom` 0: superuser flag Edit Users. 1: the viewer's `ha` pref. 2: both.
- **Give Newday:** moves the target's `lasthit` back one game day so they get a new day.
- **Fix Navs:** clears the target's `allowednavs` and saved `output`.
- **Kill Player:** sets the target's `kp` pref. The next time they load the village, forest or grotto they are killed and sent to the Shades. `kp` clears on their next new day.
- Each action is written to the debug log.

## Settings
| Setting | Description | Default |
|---|---|---|
| runfrom | Navs appear when: Flag for Edit Users / Preference Set / Both | Flag for Edit Users |
| hakil | Kill Player enabled | Yes |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| ha | Has access to these functions | 0 |
| kp | Player has been killed (pending) | 0 |

## Hooks
- `biostat`: adds the admin navs.
- `village`, `forest`, `superuser`: carry out a pending kill.
- `newday`: clears `kp`.

## Database & files
Updates `accounts` directly.

## Notes
- With `runfrom` = 1, any player with `ha` set can give new days and kill others, even without superuser flags.
- The run page never checks access itself; it trusts the bio navigation to show the actions only to the right people.
- The bio hook puts the `char` URL value into SQL unescaped (`login='$char'`). Forced navigation limits who can supply it.
