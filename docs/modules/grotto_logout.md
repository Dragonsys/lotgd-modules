# Grotto Logout

`classic-lotgd/grotto_logout.php` · **Category:** Administrative · **Version:** 0.0.5 · **Author:** MarcTheSlayer
**Requires:** None
**Source:** grotto_logout_v0.0.5.zip from dragonprime-reborn.ca

## Summary
Adds a "Log Out" link in the Superuser Grotto so staff can log out directly from there and come back to the Grotto at next login.

## Resurrection compatibility
**Not planned for conversion.** A staff helper that is a single link.

## What it does
- For megausers and for accounts whose `allow` pref is set, the Grotto gets "Log Out" under Navigation (`login.php?op=logout&grotto=1`).
- On that logout the player's current location is saved, their location is set to `logoutloc` (default "The Grotto", shown in the online list), and the restore page is set to `superuser.php`.
- On the next login the saved location is restored.
- If a player loses access but their restore page is still `superuser.php`, it is reset to `village.php` to avoid the "hacked" page.

## Settings
| Setting | Description | Default |
|---|---|---|
| logoutloc | Location shown for players who logged out from the Grotto | The Grotto |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| allow | Allowed to log out from the Grotto | (empty = no) |
| lastloc | Location before logging out | (empty) |

## Hooks
- `superuser`: Log Out link.
- `player-login`: restore saved location.
- `player-logout`: save location, set Grotto location and restore page.

## Database & files
None.

## Notes
None of note; small and self-contained.
