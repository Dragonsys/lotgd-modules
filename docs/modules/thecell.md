# The Cell

`classic-lotgd/thecell.php` · **Category:** PQcomp · **Version:** 2.1 · **Author:** Lonny Luberts
**Requires:** None
**Source:** thecell98.zip from dragonprime-reborn.ca

## Summary
A moderation "jail": staff with access can lock a player into an interrogation room where the only thing they can do is talk with staff. Useful for dealing with troublemakers privately.

## Resurrection compatibility
**Not planned for conversion.** Its staff link goes back to `superuser.php`, which moves into `staff/` in game 2.0.0 with no redirect from the old address, so the link would break. I'm not keeping it going, and I removed the converted copy.

## What it does
- Staff whose `thecell` preference is set (set it per user in the user editor) get a **The Cell** link in the superuser grotto.
- The room ("Interrogation Room") has a commentary area (section `thecell`) and a Refresh link. Staff also see a list of online players who are in the cell or are currently viewing it, with a **Let Out** link next to jailed players, and a name search form to pick a player to lock up.
- A jailed player (`incell` pref) is redirected to the cell on every page hit that is not `runmodule.php`. Trying to open mail, petitions or the MoTD shows a "Access Restricted from the Cell!" popup instead. Viewing a bio also sends them back to the cell.
- On entering, the player's location is saved and blanked; leaving via "Return to the Village" or "Return to the Grotto" restores it. Jailed players get no Village link.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| incell | In The Cell? | 0 |
| commons | Cell location (set to 1 while viewing the cell) | 0 |
| location | Backup of user location | (empty) |
| thecell | Admin/Moderator cell access | 0 |

## Hooks
- `everyhit` – redirects jailed players to the cell (or to the restriction popup for mail/petition/motd).
- `superuser` – grotto link for staff with access.
- `biostat` – redirects jailed players back to the cell.

## Database & files
No tables. Page code is in `modules/lib/thecell.php`; uses `module_userprefs` and `accounts` directly.

## Notes
- The jail only blocks non-`runmodule.php` scripts; any module page linked from the cell (none by default) would still work.
- The search form's POST field `whom` goes into a `LIKE '%...%'` query unescaped (SQL injection), but only staff with the `thecell` pref can reach it.
- `everyhit` reads `$_SERVER['argv']`, which depends on PHP's `register_argc_argv`; if it is off the "nonono" check never matches but the logic still works through `$SCRIPT_NAME`.
- Blanking `location` hides the player from location-based online lists while in the cell.
