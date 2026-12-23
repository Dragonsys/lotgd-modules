# Badnaved Players

`classic-lotgd/badnaved_players.php` · **Category:** Administrative · **Version:** 0.0.2 · **Author:** MarcTheSlayer
**Requires:** None
**Source:** badnaved_players_v0.0.2.zip from dragonprime-reborn.ca

## Summary
An admin helper that counts players stuck on the "badnav" page and lets staff reset their navigation in bulk.

## Resurrection compatibility
**Not planned for conversion.** An admin helper that resets the navigation of players stuck on the badnav page, left unconverted.

## What it does
- **Superuser grotto**: for staff with any of megauser, edit petitions, edit comments, edit users, edit config or developer flags, an "Actions > Badnaved Players (N)" nav, where N is the number of accounts whose `restorepage` contains `badnav.php` (shown in blinking red when above 0).
- The page lists those players with a checkbox each; "Fix Them" clears `allowednavs`, `restorepage` and `specialinc` and deletes their saved page output, so their next page load works normally.

## Settings
None.

## Player preferences
None.

## Hooks
- `superuser`: the counter nav.

## Database & files
Updates `accounts` and deletes from `accounts_output`. No tables of its own.

## Notes
- `badnaved_players_run()` has no superuser check; it relies on the grotto nav. The POSTed account ids go into SQL unescaped (admin-only).
- Runs a full `accounts` table scan with `LIKE '%badnav.php%'` every time the grotto loads.
- The list loop never increments `$i`, so all rows get the same row colour.
