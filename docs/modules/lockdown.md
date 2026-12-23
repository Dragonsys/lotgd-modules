# Lockdown

`classic-lotgd/lockdown.php` · **Category:** Administrative · **Version:** 0.16 · **Author:** Chris Vorndran
**Requires:** None
**Source:** lockdown.zip from dragonprime-reborn.ca

## Summary
A prank/punishment tool: a player flagged by staff is sent to the Shades whenever they try to enter the village, the Grotto or the end of a bio. The author's description says it was "made to have fun with" a specific player.

## Resurrection compatibility
**Not planned for conversion.** A prank tool. In the original a typo in the alive flag leaves a flagged player in a redirect loop instead of the Shades. I removed its converted copy.

## What it does
- Staff set the `lockdown` (permanent) or `templock` (until next new day) pref on a player in the user editor.
- When that player triggers the `village`, `superuser` or `bioend` hook, the module sets their hitpoints to 0 and redirects them to `shades.php`.
- `templock` is cleared at the next new day.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| lockdown | Is this user on lockdown | 0 |
| templock | Is this user temporarily locked down | 0 |
| count | Times this user has been locked down | 0 |

## Hooks
- `village`, `superuser`, `bioend` – redirect to the Shades.
- `newday` – clears `templock`.

## Database & files
None.

## Notes
- `$sesssion['user']['alive'] = false` is a typo, so the player is never actually set dead. Core's `shades.php` sends living players back to the village, which redirects to the Shades again. The result is a redirect loop rather than a stay in the Shades.
- `count` is never increased, because `redirect()` exits before the increment.
