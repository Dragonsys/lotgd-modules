# Clan Admin Functions

`classic-lotgd/clanadmin.php` · **Category:** Clan · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** None
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
Lets clan leaders close their clan to new applications, and blocks applications to closed clans.

## What it does
- **Clan hall**: leaders (rank Leader or higher) see "Open Clan for Applications" or "Close Clan for Applications" under "Clan Administrative".
- Closing sets the clan's `clanclosed` flag; opening clears it.
- **Applying**: when a player opens `clan.php?op=apply&to=<clan>` for a closed clan, the page is replaced by "Sorry, this clan does not accept applications."

## Settings
None.

## Player preferences
None. Per-clan object pref `clanclosed` (0/1).

## Hooks
- `header-clan` – blocks the apply page for closed clans.
- `clanhall` – open/close navs for leaders.

## Database & files
None beyond `module_objprefs`.

## Notes
- The run page does not check the clan rank again; it trusts that the nav is only offered to leaders.
- The run function ends with `set_module_objpref("clans", <clanid>, "filename", $url)` using an undefined `$url`, writing an empty value into another module's objpref namespace. Leftover code.
- Only the apply page is blocked; the clan list on other pages still shows closed clans.
