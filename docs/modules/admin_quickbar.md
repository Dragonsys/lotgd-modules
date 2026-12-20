# Admin Quickbar

`classic-lotgd/admin_quickbar.php` · **Category:** Administrative · **Version:** 1.0 · **Author:** Eric Stevens
**Requires:** None
**Source:** lotgd-archivist/lotgd_1.x (1.0.6+classic+jt+ext/modules)

## Summary
Adds a small command box at the top of every page for staff, so they can jump straight to user editing, logs, settings, raw SQL and similar admin pages by typing a short command.

## What it does
- On every page header, staff who hold at least one superuser flag enabled in the settings see a form: "Admin Quickbar Action" and "Arguments", with examples (`user MightyE`, `log MightyE`, `paylog`, `settings`, `modulesettings admin_quickbar`, `logout`, `sql`, `php`, `newday`).
- Commands (spaces in the action are removed) and the permission each needs:
  - `user` / `edituser` / `useredit` – look up the named player and open the user editor (SU_EDIT_USERS).
  - `log` / `debuglog` / `userlog` / `userdebuglog` / `debugloguser` – meant to open the player's debug log (see Notes).
  - `paylog` (SU_EDIT_PAYLOG), `settings` / `config` (SU_EDIT_CONFIG), `modulesettings <module>` / `moduleconfig` (SU_MANAGE_MODULES), `sql` / `rawsql` and `php` / `rawphp` (SU_RAW_SQL), `newday` (SU_INFINITE_DAYS), `logout` (anyone).
  - Anything else is passed to the `admin_quickbar_action` hook so other modules can add commands.
- Failures show a "Quickbar Error" page with the action, arguments and reason, plus the superuser navs.
- Warning from the settings page: opening this to too many staff lets them escape normal game flow (for example leave a fight).

## Settings
| Setting | Description | Default |
|---|---|---|
| show_mounts | Show to mount editors | Yes |
| show_creatures | Show to creature editors | Yes |
| show_petitions | Show to petition viewers | Yes |
| show_moderator | Show to comment moderators | No |
| show_donations | Show to donation editors | Yes |
| show_users | Show to user editors | Yes |
| show_config | Show to game config editors | Yes |
| show_infinite_days | Show to users with infinite days | No |
| show_equipment | Show to equipment editors | No |
| show_paylog | Show to paylog editors | Yes |
| show_modules | Show to module managers | Yes |
| show_translator | Show to translators | No |
| show_raw_sql | Show to raw SQL / raw PHP users | Yes |

## Player preferences
None.

## Hooks
- `everyheader`: draws the quickbar form for permitted staff.

The module also provides hooks `admin_quickbar_action`, `admin_quickbar_get_view_perms` and `admin_quickbar_get_exec_perms` for other modules.

## Database & files
None.

## Notes
- The debug-log commands check `$perms['user']`, but the key is `users`, so they always fail with "You do not have permission".
- `newday` has no `break`; without permission it falls into the default branch and reports "not a valid command". A command handled by the `admin_quickbar_action` hook that does not redirect still ends with the "no permission" error, because that error is printed unconditionally after the switch. `debug($perms)` is left in.
- The hidden input is written as `"{htmlentities($REQUEST_URI)}"` inside a string, which PHP does not evaluate as a function call: the raw request URI is placed unescaped in the attribute (the input has no name, so it is never used). Only staff see it.
- The form posts to `op=do`, registered with `addnav`, so players without the bar cannot reach the run page.
