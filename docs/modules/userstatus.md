# User Status - Appear Offline and more

`classic-lotgd/userstatus.php` · **Category:** User · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** None
**Source:** NB-Core/modules (general)

## Summary
Lets players pick a status (Appear Offline, Visible, Busy, Afk) and a short status message. "Appear Offline" hides them from online lists. It relies on hooks and the Doctrine database layer of the NB-Core core and will not work on a DragonPrime 1.1.x core.

## What it does
- **Preferences:** "Set User Status" link under "User Status". The page has a status dropdown (from the `statusnames` table) and a free-text status message; saving stores them and clears the offline-users cache.
- **Appear Offline (status 0):** the player is removed from the logged-in list (`loggedin` hook) and shown as offline in the warrior list, friend list, bio and online checks (`is-player-online`).
- **Writing mail:** when a player writes to someone whose status is Busy or Afk (id above 1), the recipient's status is shown, plus the status message if one is set.
- Players without a saved status count as Visible.
- **Character deletion:** removes the player's status row.

## Settings
None (only an empty title row).

## Player preferences
None (data is kept in its own table).

## Hooks
- `footer-prefs`: link to the status page.
- `loggedin`: removes "Appear Offline" players from the online list (then falls through to the warrior-list handling).
- `warriorlist`, `friendlist-friends`: sets `loggedin` to 0 for "Appear Offline" players.
- `biotarget`, `is-player-online`: sets `loggedin` to 0 if the player appears offline.
- `mail-write-notify`: shows the recipient's status and message.
- `delete_character`: deletes the status row.

## Database & files
- Creates `userstatus` (acctid primary key, statusid, statusmessage text) and `statusnames` (statusid auto-increment, statusname), and fills `statusnames` with 0 Appear Offline, 1 Visible, 2 Busy, 3 Afk if empty. Uninstall keeps both tables (the drops are commented out).
- Uses `Lotgd\MySQL\Database` / Doctrine DBAL with bound parameters, and the data cache key `offlineusers` (60 seconds).

## Notes
- Needs the NB-Core core: Doctrine access via `Lotgd\MySQL\Database`, and the `loggedin`, `is-player-online`, `mail-write-notify` and `friendlist-friends` hooks, which are not part of the DragonPrime 1.1.x core.
- The status message is put into the form's `value='...'` after `htmlentities(..., ENT_COMPAT)`, which does not encode single quotes, so a message with `'` breaks out of the attribute (self-XSS on the player's own status page only). Elsewhere the message goes through `output()`.
- Posted `statusid` is cast to int but not checked against `statusnames`; any number can be saved (it then has no name).
- No length limit on the status message.
