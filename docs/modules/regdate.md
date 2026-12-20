# Registration Date

`classic-lotgd/regdate.php` · **Category:** General · **Version:** 1.0 · **Author:** Sixf00t4 and CortalUX
**Requires:** None
**Source:** regdate.zip from dragonprime-reborn.ca

## Summary
Records the date and time each new character is created and shows it on their bio page. Accounts that existed before the module was installed show "Unknown".

## What it does
- **Install:** stores the highest existing account id in the hidden `numInacc` setting and reports how many existing users will never have a registration time.
- **Character creation:** stores the creation date (`d-m-Y`) and time (`H:i:s`) in the new account's prefs.
- **Login:** if a player has no date recorded yet, the current date/time is stored (these older accounts are still shown as "Unknown").
- **Bio pages:** if `allowBio` is on (or `allowAdmin` is on and the viewer has the YoM-warning superuser flag), and the viewer's own `check_show` pref is on, shows "Registration Date" and "Registration Time" for the viewed player. Accounts with id ≤ `numInacc` show "Unknown".
- Players can toggle `check_show` in their preferences when bio display is allowed.

## Settings
| Setting | Description | Default |
|---|---|---|
| allowBio | Allow users to see registration dates in bios? | 1 |
| allowAdmin | Allow admins to see registration dates in bios (overrides the user setting for admins)? | 1 |
| numInacc | Number of inaccurate rows (hidden) | 0 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| regdate | Registration date (view only) | (empty) |
| regtime | Registration time (view only) | (empty) |
| check_show | Show registration dates in bios? | 1 |

## Hooks
- `process-create` — stores the date for new characters.
- `player-login` — fills in missing dates.
- `biostat` — shows the date on bios.
- `checkuserpref` — controls whether `check_show` is editable.

## Database & files
Reads `accounts`. `modules/regdate/readme.txt` only covers copying the file and activating it.

## Notes
- `checkuserpref` uses `$args['name']="check_show"` (assignment, not comparison), so the same allow rule is applied to every pref of the module.
- `check_show` is the viewer's pref, not the viewed player's, so players cannot hide their own date from others.
- The module file starts with `require_once("common.php")`, which is unnecessary inside a module.
- Dates use the server's local time and day-month-year format.
