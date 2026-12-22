# Karma

`classic-lotgd/karma.php` · **Category:** Account · **Version:** 0.0.1 · **Author:** Stephen Kise
**Requires:** None
**Source:** lotgd-archivist/lotbd-modules (src)

## Summary
An unfinished stub from Legend of the Blue Dragon for a player karma (+k/-k) system on bios. Only module info and hook registration exist. Do not enable it.

## Resurrection compatibility
**Not planned for conversion.** It is an unfinished stub with no working code.

## What it does
Nothing. Comments describe the plan: a coloured karma stat in bios, a button to give karma, mail notifications, respecting blocked players, and a daily reset of who a player has given karma to.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| karma | Karma count (view only) | 0 |
| given | Players this user has given karma to (view only) | [] |

## Hooks
Registered but unhandled (no `karma_dohook()`):
- `biostat`
- `newday_runonce`

## Database & files
None.

## Notes
- `karma_install()` does not `return true`, so the install is reported as failed. No `_dohook` or `_uninstall` function exists. `biostat` is not a stock 1.1.x hook.
