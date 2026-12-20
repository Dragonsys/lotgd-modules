# DragonKills & Reg Users

`classic-lotgd/dkreguser.php` · **Category:** General · **Version:** 1.0 · **Author:** Dragon89
**Requires:** None
**Source:** dkreguser.zip from dragonprime-reborn.ca

## Summary
Shows two lines on the login (index) page: the total number of dragon kills on the server and the number of registered players.

## What it does
- On the index page: "There are a total of N Dragonkills to date." (or "no Dragonkills") and "There are a total of N registered players in the realm." Each line can be turned off.

## Settings
| Setting | Description | Default |
|---|---|---|
| showdks | Show dragonkills on index | 1 |
| showreg | Show registered players on index | 1 |

## Player preferences
None.

## Hooks
- `index` – prints the two lines.

## Database & files
Reads `accounts` (sum of dragonkills, count of accounts) on every index page view.

## Notes
- The table name `accounts` is hardcoded without `db_prefix()`, so the module breaks on servers that use a table prefix.
- The player count includes every account (admins, unvalidated, etc.).
