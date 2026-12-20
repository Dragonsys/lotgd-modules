# Hall of Fame: Clan Player Kills

`classic-lotgd/hofclanpk.php` · **Category:** General · **Version:** 1.0 · **Author:** Chris Vorndran, modified by Oliver Brendel
**Requires:** pktrack 1.0
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
A Hall of Fame list ranking clans by the total player kills of their members, using the `pktrack` module's counts.

## What it does
- Adds "Clan Player Kills" under "Clan Rankings" in the Hall of Fame.
- For each clan: number of members who have a `pktrack` count, total kills, and a "PK to Member Ratio" column. Sorted by kills, then fewer members first. The player's own clan is highlighted.
- Paged by `pp` entries.

## Settings
| Setting | Description | Default |
|---|---|---|
| pp | Listings per page | 50 |

## Player preferences
None.

## Hooks
- `hof-add` (priority 81) – adds the link.

## Database & files
Reads `accounts`, `clans` and `module_userprefs` (pktrack/count).

## Notes
- The ratio column divides `$row['dks']`, which is not selected, so it always shows 0.
- Page count is based on the total number of clans, not on clans that have kill data, so trailing pages can be empty.
- Uses the `trhilight` CSS class for the own clan, which most templates do not define.
