# Restore Specialty

`classic-lotgd/restorespecialty.php` · **Category:** General · **Version:** 1.0 · **Author:** Chris Vorndran
**Requires:** None
**Source:** restorespecialty.zip from dragonprime-reborn.ca

## Summary
A repair tool for corrupted databases: on each player's next new day it rewrites their specialty skill points from their level, once per player.

## Resurrection compatibility
**Not planned for conversion.** A one-off repair tool.

## What it does
On the first new day after activation, for each player who has not been processed (`hasuser` = 0):
- Finds the module that owns the player's current specialty (via the `specialtymodules` hook).
- Sets that module's `skill` pref to the player's level and `uses` to `ceil(level / 3)`.
- Marks the player as done.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| hasuser | This player's specialty has been fixed up | 0 |

## Hooks
- `newday`: the one-time reset.

## Database & files
None.

## Notes
- It overwrites whatever skill the player had, so only enable it when the data really is damaged, then deactivate it.
- For players with no specialty, the prefs are written under an empty module name.
