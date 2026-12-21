# Hidden Players

`classic-lotgd/hiddenplayers.php` · **Category:** Administrative · **Version:** 20050509 · **Author:** Sixf00t4 - edit from XChrisX's onlinelist
**Requires:** None
**Source:** hiddenplayers.zip from dragonprime-reborn.ca

## Summary
Replaces the "Characters Online" list on the login/home page so that chosen accounts (e.g. staff) are left out of it.

## Resurrection compatibility
**Not planned for conversion.** It only hides chosen accounts from the online list on the login page.

## What it does
- Takes over the core online character list: shows logged-in, unlocked accounts active within the login timeout, highest level first, skipping anyone whose `hidden` pref is set.
- Admins mark accounts as hidden in the user editor (module prefs).

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| hidden | User is hidden from the online list | No |

## Hooks
- `onlinecharlist`: builds the list and marks it handled.

## Database & files
Reads `accounts`.

## Notes
- The heading "Characters Online (N Player)" uses the total count including hidden players, so the number gives them away; only the returned `count` excludes them.
- The file starts with the short tag `<?`; it will not run if `short_open_tag` is off.
- `define("ALLOW_ANONYMOUS", true)` inside the hook does nothing useful and warns if the constant already exists; `allowanonymous` is set but there is no run function. `$onlinecount_players` is used without being initialised.
- Does one pref lookup per online player.
