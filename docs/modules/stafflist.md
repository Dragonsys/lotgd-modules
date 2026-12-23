# Staff List

`classic-lotgd/stafflist.php` · **Category:** Administrative · **Version:** 1.2 · **Author:** Red Yates
**Requires:** None

## Summary
A public page listing the server's staff, ordered by a rank number you set per player, with optional description and online status. Viewable without logging in.

## Resurrection compatibility
**Not planned for conversion.** A public page that lists staff by rank, with optional descriptions. I took its converted copy out.

## What it does
- Adds "Staff List" to the village info nav and to the About page.
- Shows a table of every account whose `rank` pref is above 0, highest rank first (ties by account id): name (linked to bio when the viewer is logged in and `biolink` is on), sex, optional description, optional online Yes/No.
- Shows the `blurb` setting under the list. Newlines in the blurb are converted to line codes on save.
- To add someone: edit that player's prefs for this module and set `rank` (e.g. Mod 1, Admin 4, Owner 6) and optionally `desc`.
- The list is cached for 600 seconds; the cache is cleared when a ranked staff member logs in or out.

## Settings
| Setting | Description | Default |
|---|---|---|
| biolink | Link staff names to their bios | Yes |
| showdesc | Show staff member description fields | Yes |
| showon | Show if staff member is online | Yes |
| blurb | Blurb to be displayed below the staff list (textarea) | (empty) |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| rank | Arbitrary ranking number (higher means higher on list; 0 = not listed) | 0 |
| desc | Description to be put in the staff list | I work here? |

## Hooks
- `village`: adds the Staff List nav in the info section.
- `about`: adds the Staff List nav on the About page.
- `validatesettings`: converts newlines in `blurb`.
- `player-login`, `player-logout`: invalidate the cached list when a staff member logs in/out.

## Database & files
No tables. Reads `accounts` joined twice with `module_userprefs`.

## Notes
- `allowanonymous` is set, so the list is public.
- The query inner-joins both the `rank` and `desc` pref rows, so a player only appears if a `desc` row is actually stored (saving the module prefs form normally stores both).
- Changing someone's rank does not clear the cache; it can take up to 10 minutes to show.
