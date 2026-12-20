# ipcheck

`classic-lotgd/ipcheck.php` · **Category:** Administrative · **Version:** 0.8 · **Author:** Rapsoel
**Requires:** None
**Source:** ipcheck.zip from dragonprime-reborn.ca

## Summary
A simple German-language multi-account finder for the Superuser Grotto: lists accounts by id with their last IP and another account sharing that IP.

## Resurrection compatibility
**Not planned for conversion.** The game's own staff tools already do this with proper permission checks: the ban setup lists accounts sharing a browser ID or a similar last IP, and the account search finds accounts by IP, email or browser ID. The original also looped over every account with unescaped SQL.

## What it does
- **Grotto nav** "Nach Multiaccounts suchen" (search for multi-accounts), shown only to superusers whose `allowed` pref is 1 (set for the admin who installs the module).
- The page loops over account ids 1 to `maxid` and prints id, name, last IP and, if any, the name of one other account with the same last IP.

## Settings
| Setting | Description | Default |
|---|---|---|
| maxid | Check accounts up to this user id | 50 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| allowed | User may access the module (Grotto users only) | 0 (1 for the installing admin) |

## Hooks
- `superuser` – Grotto nav.

## Database & files
Reads `accounts` (two queries per account id).

## Notes
- Only shows the first matching account per IP; missing ids still produce a row. Core's own user editor already offers better IP/ID matching.
- The run page does not re-check the `allowed` pref; it relies on the Grotto nav.
- Two queries per id make large `maxid` values slow.
