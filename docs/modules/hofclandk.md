# Hall of Fame: Clan Dragon Kills

`classic-lotgd/hofclandk.php` · **Category:** General · **Version:** 1.0 · **Author:** Chris Vorndran
**Requires:** None
**Source:** hofclandk.zip from dragonprime-reborn.ca

## Summary
Adds a Hall of Fame page ranking clans by the total dragon kills of their members.

## What it does
- HoF nav "Clan Rankings > Clan Dragon Kills".
- Table of clans: rank, name, member count, total DKs, and DK-per-member ratio. Sorted by total DKs, ties broken by fewer members. The viewer's own clan is highlighted.
- Paged at `pp` clans per page.

## Settings
| Setting | Description | Default |
|---|---|---|
| pp | Listings per page | 50 |

## Player preferences
None.

## Hooks
- `header-hof`: adds the link.

## Database & files
Reads `accounts` and `clans`.

## Notes
- Rank numbers restart at 1 on each page.
- Member count includes applicants (anyone with that `clanid`).
