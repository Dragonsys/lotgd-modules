# Keep Track of Monster Kills

`classic-lotgd/monsterkills.php` · **Category:** Forest · **Version:** 20070207 · **Author:** Sixf00t4
**Requires:** None
**Source:** monsterkills0.zip from dragonprime-reborn.ca

## Summary
Counts each player's forest monster kills and adds a "Most Monster Kills" Hall of Fame page.

## What it does
- Every won forest battle adds 1 to the player's `kills` pref.
- The count is reset on dragon kill if `reset` is on.
- Hall of Fame: "Most Monster Kills" under Warrior Rankings lists the top `list` players by kills.

## Settings
| Setting | Description | Default |
|---|---|---|
| reset | Reset count on DK | 1 |
| list | How many to show in the HoF | 25 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| kills | Current monster kills | 0 |

## Hooks
- `battle-victory` – counts forest kills.
- `footer-hof` – HoF link.
- `dragonkill` – optional reset.

## Database & files
No tables; the HoF query joins `module_userprefs` and `accounts`.

## Notes
- In `getmoduleinfo`, `"vertxtloc">"http://..."` uses `>` instead of `=>`, so the version-check URL is not set (a harmless boolean entry is added instead).
- The HoF does not hide superusers or locked accounts. It uses `$session` without declaring it global, so the current player's row is never highlighted.
