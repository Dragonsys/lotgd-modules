# Badnav Log

`improbable-island/modules/badnavlog.php` · **Category:** Administrative · **Version:** 1.0.1 · **Author:** Cousjava
**Requires:** None
**Source:** lotgd-archivist/Improbable-Island

## Summary
A debugging aid meant to log each time a player hits badnav (the "page you were on is not allowed" screen). As written it does not work, and its uninstall drops the wrong table.

## What it does
- On install creates a `badnavlog` table (entry id, date, user id, allowed navs, saved page output).
- On each `badnav` hook it tries to insert a row with the player's id, `$session['allowednavs']` and their stored output.
- No admin page to view the log; it would have to be read in the database directly.

## Settings
None.

## Player preferences
None.

## Hooks
- `badnav` – tries to log the event. Stock 1.1.x core does not have this hook; it comes from Improbable Island's (later) core.

## Database & files
- Creates table `badnavlog`.
- Reads the `output` column from a table named `accounts_prefix`, which no core version has (probably a typo for the table that holds saved page output).

## Notes
- **Uninstall drops `cityprefs`, not `badnavlog`** (copy-paste error). Uninstalling this module would delete the `cityprefs` module's table and all city data. Do not uninstall it through the module manager without fixing this first.
- The logging cannot work: it selects from a nonexistent table `accounts_prefix`, inserts `$accountsoutput` (an array) as a string, has an unbalanced quote at the end of the VALUES list (`'$accountsoutput)`), and does not escape `allowednavs`, which contains quotes in serialized form. The INSERT will always fail with an SQL error.
- `allowednavs` content comes from server-generated links, so this is a broken query rather than a player-exploitable injection, but it should be escaped if the module is ever fixed.
