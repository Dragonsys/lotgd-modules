# Grotto Warriors Online

`classic-lotgd/grotto_warriorsonline.php` · **Category:** Administrative · **Version:** 0.0.4 · **Author:** MarcTheSlayer
**Requires:** None
**Source:** grotto_warriorsonline_v0.0.4.zip from dragonprime-reborn.ca

## Summary
Adds Grotto links that open popups listing who is online and the newest registered players, with a short bio view, so staff do not have to leave the Grotto. The popup page itself has no permission check and contains an SQL injection.

## Resurrection compatibility
**Not planned for conversion.** The core online list and account list already cover it.

## What it does
- **Grotto, Actions**: "Warriors Online (N)" opens a popup table of players logged in within the login timeout: alive, level, name (mail and bio links), location, race, sex, last on.
- For staff with SU_EDIT_USERS also "Warriors New (N)": the `shownew` most recently registered accounts, with "Days Since" registration; N counts registrations within `newplayers`.
- Clicking a name opens a shortened bio: clan rank, title, level, resurrections, race, gender, specialty, mount, dragon kills, bio text and the last 50 news entries.

## Settings
| Setting | Description | Default |
|---|---|---|
| shownew | How many newest warriors to show | 20 |
| newplayers | Count new players registered within | 5 days |

## Player preferences
None.

## Hooks
- `superuser`: runs two count queries and adds the popup links.

## Database & files
Reads `accounts`, `clans`, `mounts`, `news`.

## Notes
- **Security:** the module sets `override_forced_nav` and the run function has no superuser check, so any logged-in player can open `runmodule.php?module=grotto_warriorsonline` (online list with locations) and `&subop=new` (newest accounts).
- **Security:** `op=bio` puts `userid` from the query string into SQL unescaped (`WHERE acctid = '$userid'`); with forced nav overridden this is an SQL injection reachable by any logged-in player.
- **Security:** the `ret` parameter is written into `<a href="...">` without HTML escaping (only `cmd_sanitize`), a reflected XSS.
- Uses `each()` in the news loop, removed in PHP 8.
- The "New" count shown in the popup comes from the `count` URL parameter, not a query.
