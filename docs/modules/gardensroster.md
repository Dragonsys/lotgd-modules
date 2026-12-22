# Gardens Roster

`classic-lotgd/gardensroster.php` · **Category:** Gardens · **Version:** 1.0 · **Author:** Chris Vorndran
**Requires:** None
**Source:** gardensroster.zip from dragonprime-reborn.ca

## Summary
Shows a line in the gardens listing which logged-in players are currently there ("Looking around the Gardens you see...").

## Resurrection compatibility
**Not planned for conversion.** I don't plan to convert the roster line.

## What it does
- Entering the gardens marks the player as in the gardens; visiting the village clears the mark.
- The gardens page lists all players who are marked, logged in, and active within the login timeout. The viewer appears as "Yourself".
- Nothing is shown if nobody is there.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| ingardens | Is this user in the Gardens | No |

## Hooks
- `gardens`: sets the flag and prints the roster.
- `village`: clears the flag.

## Database & files
Queries `accounts` joined with `module_userprefs`; no tables of its own.

## Notes
- The flag is only cleared in the village, so a player who leaves the gardens by another route (e.g. a module page, or logs out and the timeout has not passed) can still be listed for a while.
