# Player Buff Manager

`classic-lotgd/buffmanage.php` · **Category:** Administrative · **Version:** 1.0 · **Author:** ThricebornPhoenix, Suggested by DaveS
**Requires:** None
**Source:** buffmanage.zip from dragonprime-reborn.ca

## Summary
Staff tool to view, remove and edit any player's active buffs. Useful for fixing stuck buffs, but the edit function evaluates form input as PHP code.

## What it does
- For staff with the Edit Users flag (`SU_EDIT_USERS`):
  - On a player's bio, a "Buffs:" list of their buff names and an "Edit Buffs" nav.
  - In the user editor, an "Edit Buffs" nav under Operations.
- **View:** shows every field of every buff the player has, with "Remove" and "Edit" navs for each.
- **Remove:** strips the buff (for yourself via `strip_buff`, for others by rewriting `accounts.bufflist`). A debuglog entry is written.
- **Edit:** shows every buff field in a form; saving replaces the buff. For other players, values containing `<...>` placeholders (e.g. `<level>` or `<module|pref>`) are converted and evaluated as in the core buff system.

## Settings
None.

## Player preferences
None.

## Hooks
- `biostat`: buff list and Edit Buffs nav on bios.
- `footer-user`: Edit Buffs nav in the user editor.

## Database & files
Reads and writes `accounts.bufflist`. Keeps the list being edited in `$session['tempbufflist']`.

## Notes
- **Security:** `buffmanage_calc()` passes edited field values through `eval()`. Any staff member with Edit Users can run arbitrary PHP on the server by entering a value containing `<` or `>`. Only grant this to people you would trust with server access.
- POST values are serialized straight into an UPDATE query without escaping; a value containing a single quote breaks the query (SQL injection by staff).
- Editing an online player's buffs is unreliable: their session writes its own buff list back on their next page load.
- Uses `each()`, removed in PHP 8.
- The run function does not re-check the staff flag; it relies on the links only being offered to staff.
