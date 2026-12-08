# Default Preferences entries

`improbable-island/modules/defaultpreferences.php` · **Category:** Administrative · **Version:** 2009-06-02 · **Author:** Dan Hall
**Requires:** None
**Source:** lotgd-archivist/Improbable-Island

## Summary
Sets a few account preferences once per player on their first new day: timestamps in commentary, email notification on new mail, and email for system mail. Small and harmless; runs on stock core.

## What it does
- On the player's first new day after activation (while `hasbeenset` is 0) it sets `prefs['timestamp'] = 2`, `prefs['emailonmail'] = 1` and `prefs['systemmail'] = 1`, then marks the player as done.
- Existing players get these values too on their next new day, overwriting what they had chosen.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| hasbeenset | Default preference entries have been applied | 0 |

## Hooks
- `newday`: applies the defaults once.

## Database & files
None (changes the serialized `accounts.prefs` via the session).

## Notes
- `timestamp = 2` is a display mode for commentary timestamps on Improbable Island; on stock 1.1.x check that value is meaningful for your core.
