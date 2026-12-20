# Switch Accounts

`classic-lotgd/switch.php` · **Category:** Miscellaneous · **Version:** 0.1 · **Author:** Stephen Kise
**Requires:** None
**Source:** lotgd-archivist/lotbd-modules (src)

## Summary
Lets a player link several of their characters and switch between them with one click instead of logging out and in. From Legend of the Blue Dragon. It skips the normal login checks, including bans, which matters on servers that limit multi-accounting.

## What it does
- **Character stats** (only on `village.php` outside special events): a "Log Out" / "Switch" line under Vital Info.
- **Switch page**: lists linked characters with "Del" (unlink) and a link to switch into each, plus "Link an account".
- **Link an account**: the player enters the other character's login and password. If they match an account (and it is not the current one), both accounts get a link to each other.
- **Switching**: marks the current account logged out, the target logged in, loads the target account into the session and redirects to its restore page (or the news).

## Settings
| Setting | Description | Default |
|---|---|---|
| charstat | Where to place the logout and switch links | Vital Info |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| accounts | Accounts this player has validated (JSON list of acctids, view only) | [] |

## Hooks
- `charstats` – Log Out / Switch links.

## Database & files
Reads and updates `accounts` directly. No tables.

## Notes
- Written for Legend of the Blue Dragon; it assumes double-md5 password hashes and uses `?:` (PHP 5.3+). `FILTER_SANITIZE_STRING` is deprecated in PHP 8.1 and removed in PHP 9.
- **Security:** switching bypasses the core login: no ban check (`lib/checkban.php` is included but never called), no session id regeneration. A banned or locked character that was linked earlier can still be entered.
- The link form is an unthrottled password check against any account, so it can be used to guess other players' passwords without the login page's failure limits.
- The login field is passed through `FILTER_SANITIZE_STRING` (which encodes quotes) and the password is hashed before going into SQL, so the lookup is not injectable as written.
- The `charstat` setting is never used; the links always go to "Vital Info".
- Unsaved changes to the old character in the current request are discarded when switching.
