# Timed Combat - Teach a Player

`improbable-island/modules/timedcombat_teach.php` · **Category:** Experimental · **Version:** 2009-10-28 · **Author:** Dan Hall
**Requires:** None declared (needs timedcombat and commentaryinfo)
**Source:** lotgd-archivist/Improbable-Island

## Summary
Lets a player who has a 4-chain in Timed Combat teach the skill to one other player per game day from that player's bio. Needs the timedcombat module and Improbable Island's commentaryinfo module (to know both players are in the same chat area).

## What it does
- On another player's bio, a teach link appears if: the viewer has a best chain of 4+, has not taught today, the target does not know the skill, and both are in the same chat location (`loc` pref of commentaryinfo).
- Teaching sets the target's `able` pref in timedcombat, sends them a mail, marks the teacher as having taught today and counts it. With the medals module, the teacher gets the "Time Tutor" medal.
- New day resets the daily flag.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| taught | Number of players taught | 0 |
| taughttoday | Has taught someone today | 0 |

## Hooks
- `biostat` – shows the teach link and handles `op=teachtimedcombat`.
- `newday` – resets `taughttoday`.

## Database & files
None.

## Notes
- The teach action does not re-check the conditions when it runs; it relies on the link only being offered when they are met.
