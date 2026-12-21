# Alternative Sorting

`classic-lotgd/onlinelist.php` · **Category:** Administrative · **Version:** 1.2 · **Author:** Christian Rutsch
**Requires:** None
**Source:** onlinelist.zip from dragonprime-reborn.ca

## Summary
Replaces the "who is online" list (login page sidebar) with two groups: online staff first, then online players, each sorted by level.

## Resurrection compatibility
**Not planned for conversion.** It only splits the online list into staff and players.

## What it does
- Takes over the core online character list (`handled = true`).
- "Online Staff": logged-in, unlocked accounts with any superuser flag (`superuser > 0`), seen within the `LOGINTIMEOUT` game setting, sorted by superuser value then level.
- "Characters Online": all other logged-in, unlocked accounts in the same time window, sorted by level.
- Each group shows a count and the names, or "None".

## Settings
None.

## Player preferences
None.

## Hooks
- `onlinecharlist`: builds the two lists and the total count.

## Database & files
No tables; two queries on `accounts` per page that shows the list.

## Notes
- The file starts with the short open tag `<?` instead of `<?php`. With `short_open_tag` off (the default in current PHP) the code is not parsed and is printed as text; change it to `<?php`.
- Any superuser bit (even minor editor rights) puts an account in the staff list.
- `$onlinecount_mods` / `$onlinecount_players` are used without initialisation (notices only).
