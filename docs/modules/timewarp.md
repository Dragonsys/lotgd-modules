# Time Warp

`classic-lotgd/timewarp.php` · **Category:** RPGSL · **Version:** 1.13 · **Author:** RPGSL
**Requires:** None
**Source:** timewarp.zip from dragonprime-reborn.ca

## Summary
A forest event with a swirling time warp in a puddle; jumping in gives the player an extra new day, limited to a set number of uses per day.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, which is why it is not planned for conversion. Jumping into the time warp gives the player an extra new day. Resurrection allows one normal new day per game day: `resurrection_newday_eligible()` in `lib/newday_daily.php` checks the `lastnewday` marker and `newday.php` refuses a second one. A trial conversion could only give the day by setting `lastnewday` back to the previous game day before sending the player to `newday.php`, which defeats one of the core's daily safeguards, so it was not kept.

## What it does
- Forest special event (weight 20). The player can **Jump in** or **Leave it be**.
- Jumping, if the player has used the warp fewer than `allowed` times (default 1) and no warp is in progress, sends them to `newday.php` for a full new day (fresh forest fights, HP, etc.).
- If the limit is reached the puddle evaporates and the player lands on their rump.
- If the event comes up again while a warp is still flagged "in use", jumping just clears the flag ("You feel refreshed").
- Use counts reset either on the server-generated new day (`runonce` on, default) or on each player new day that was not caused by the warp.

## Settings
| Setting | Description | Default |
|---|---|---|
| allowed | Times a character can use the warp per day (not counting the day it grants) | 1 |
| runonce | Reset use counts only on the server-generated new day | 1 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| times | Times used today | 0 |
| inuse | Is the time warp in use | 0 |

## Hooks
- `newday` – adjusts the use count (a jump adds 2, the warp's own new day takes 1 back).
- `newday-runonce` – resets all players' counts with one SQL update when `runonce` is on.
- Event hook `forest` – the time warp, chance 20.

## Database & files
No tables; `newday-runonce` updates `module_userprefs` directly. `modules/timewarp/readme.txt` has standard install steps only.

## Notes
- The `inuse` flag is only cleared if the player meets the event again and jumps; until then further warps are blocked, and with `runonce` off the count is not reset on new days while it is set.
- `specialinc` is left set when the player is sent to `newday.php`, so the next forest visit resumes this event.
- Granting extra new days is a significant balance change (extra forest fights, interest, etc.).
