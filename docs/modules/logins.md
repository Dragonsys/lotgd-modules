# Login Data

`classic-lotgd/logins.php` · **Category:** Account · **Version:** 0.0.1 · **Author:** Stephen Kise
**Requires:** None
**Source:** lotgd-archivist/lotbd-modules (src)

## Summary
An unfinished stub from Legend of the Blue Dragon meant to let players see their recent logins. Only module info and hook registration exist. Do not enable it.

## Resurrection compatibility
**Not planned for conversion.** A stub that was never finished and does nothing.

## What it does
Nothing. Comments describe the plan: record each login's time, location, IP and device type, and show the last five in the Account section of preferences.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| data | The user's latest logins (view only) | [] |

## Hooks
Registered but unhandled (no `logins_dohook()`):
- `prefs-format`
- `player-login`

## Database & files
None.

## Notes
- No `_dohook` or `_uninstall` function. `prefs-format` and `player-login` are Blue Dragon hooks, not stock 1.1.x ones.
