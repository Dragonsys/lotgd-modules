# Stamina System - HOF

`improbable-island/modules/staminahof.php` · **Category:** Stamina · **Version:** 2009-08-12 · **Author:** Dan Hall, aka Caveman Joe, improbableisland.com
**Requires:** None declared (needs staminasystem / Improbable Island core stamina library)
**Source:** lotgd-archivist/Improbable-Island

## Summary
Adds an "Action Level Rankings" page to the Hall of Fame, ranking players by experience in each Stamina action (hunting, fighting, travelling, and so on). Needs the Stamina system's action data and `get_default_action_list()` from Improbable Island core.

## What it does
- Adds **Action Level Rankings** under "Warrior Rankings" in the HOF footer.
- The page lists every installed action as a nav. Picking one shows a table of Name, Rank, Level and Experience, 50 players per page, with the current player highlighted.
- Data is read from every player's serialized `actions` pref in staminasystem.

## Settings
None.

## Player preferences
None.

## Hooks
- `footer-hof` – adds the rankings link.

## Database & files
- Reads `accounts` (all names) and `module_userprefs` rows for `staminasystem`/`actions`.

## Notes
- Every page view loads and unserializes all players' action data and all account names, which gets slow on a large server.
- Players with no experience in the action are still merged into the list (from the names query) and sorted to the bottom.
- The paging loop runs `0 … pages` inclusive, so there is always one extra empty page link.
