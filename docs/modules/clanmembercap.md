# Clan Member Cap

`classic-lotgd/clanmembercap.php` · **Category:** Clan · **Version:** 20070207 · **Author:** Sixf00t4
**Requires:** None
**Source:** Clans__clanmembercap0.zip from dragonprime-reborn.ca

## Summary
Puts a ceiling on how many players a clan can hold. Once a clan is full, new applications to it are refused.

## What it does
- When a player applies to a clan (`clan.php?op=apply&to=<clanid>`), the module counts the accounts already in that clan.
- If the count is at or above `lim` (default 30), the player is redirected to a "Clan Full" page saying the clan has reached capacity at that many members, with links back to the clan hall and the village.
- By default applicants are not counted (only accounts with `clanrank > 1`); set `apps` to count them too.

## Settings
| Setting | Description | Default |
|---|---|---|
| lim | How many members are allowed per clan | 30 |
| apps | Do applicants count as members? | 0 (no) |

## Player preferences
None.

## Hooks
- `header-clan` (priority 100): checks the member count when `op=apply` and redirects if the clan is full.

## Database & files
Reads `accounts` (`clanid`, `clanrank`). No tables of its own.

## Notes
- The "not applicant" filter is `clanrank > 1`. That matches 1.1.x rank values (applicant 0, member 10, ...). On a 1.0-style rank scheme (member = 1) ordinary members would not be counted.
- It only blocks the apply step; an officer can still accept pending applicants beyond the cap, and an existing clan already over the cap is not trimmed.
- `to` is put into SQL unquoted, but it comes from a core nav link (forced navigation applies).
