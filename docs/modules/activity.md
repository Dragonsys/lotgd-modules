# Activity Core

`classic-lotgd/activity.php` · **Category:** General · **Version:** 1.00 · **Author:** Daniel Kalchev
**Requires:** None
**Source:** activity.zip from dragonprime-reborn.ca

## Summary
A small core module that keeps a per-player pool of "activity turns" for other modules to spend. On its own it does nothing visible.

## Resurrection compatibility
**Not planned for conversion.** A framework or shell module whose users are not converted, so it does nothing alone.

## What it does
- Stores the `activity` pref and refills it to `daily` (default 20) each day.
- With `systemnewday` on (default), the refill happens in the `newday-runonce` hook; otherwise it happens on each player's new day.
- On each player new day, the mount's `ac` value (if not empty) is added to the pool. It can be negative.

## Settings
| Setting | Description | Default |
|---|---|---|
| daily | Activity turns per day | 20 |
| systemnewday | Give activity turns on the system new day only | Yes |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| activity | Current activity number | 0 |

Mount prefs (`prefs-mounts`):

| Preference | Description | Default |
|---|---|---|
| ac | Change to activity from owning this mount (applied at new day) | 0 |

## Hooks
- `newday`: refill (when `systemnewday` is off) and the mount bonus.
- `newday-runonce`: refill (when `systemnewday` is on).

## Database & files
None.

## Notes
- **Default mode is broken:** `newday-runonce` runs once per game day for the whole server, in the session of whichever player triggers it. `set_module_pref` there refills only that one player. Everyone else is never refilled, though they still collect the mount bonus every new day. Set `systemnewday` to No to get per-player refills.
- There is a typo `"vertxtloc">""` (a comparison, not an array entry). It is harmless.
