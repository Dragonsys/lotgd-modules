# Kick Player

`classic-lotgd/kick.php` · **Category:** Administrative · **Version:** 1.0 · **Author:** Chris Vorndran
**Requires:** None
**Source:** kick.zip from dragonprime-reborn.ca

## Summary
Adds a "Kick Player" link to player bios for staff with user-editing rights, to log a disruptive player out (and optionally lock the account).

## What it does
- In a player's bio, users with `SU_EDIT_USERS` see "Kick Player" under Superuser.
- A confirmation page explains the action; "Kick" sets the target's `loggedin` to 0. If `lock` is on, it is meant to lock the account too.

## Settings
| Setting | Description | Default |
|---|---|---|
| lock | Does kicking a player lock their account? | 0 |

## Player preferences
None.

## Hooks
- `biostat` – the Kick nav for `SU_EDIT_USERS`.

## Database & files
Updates `accounts` directly.

## Notes
- The lock does not work: the query becomes `SET loggedin=0 AND locked=1`, which MySQL reads as `loggedin = (0 AND locked=1)`. That only logs the player out and never sets `locked`.
- Setting `loggedin=0` does not end the player's session; it only marks them offline. They can keep playing until their session expires.
- The run page does not re-check superuser rights and relies on the bio nav. `install()` uses `$session` without `global` (a harmless notice).
- The page ends with a village nav, even though it is reached from the bio.
