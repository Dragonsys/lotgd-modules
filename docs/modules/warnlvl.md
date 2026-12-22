# Warning Level and Bans

`classic-lotgd/warnlvl.php` · **Category:** Administrative · **Version:** 1.0 · **Author:** Sephiroth
**Requires:** None
**Source:** warning.zip from dragonprime-reborn.ca

## Summary
Lets staff issue warnings to players from their bio page, with an automatic ban after a set number of warnings. The warning counter and the ban are both broken, so it does not work as intended.

## Resurrection compatibility
**Not planned for conversion.** The warning counter reads the admin's own count instead of the player's, and the ban is written already expired, so the module never worked as described and I'm leaving it out.

## What it does
- **Superuser grotto:** "Warning Editor" lists every player who has a warnings value and their count.
- **Bio page:** staff with user-edit rights get **Warn Player**. After confirming:
  - The player's warning count is updated, a news line announces the warning, and the player gets a system mail with the count and how many warnings remain.
  - When the count reaches `warns` (default 1), the player gets a "Banned" mail, a news line is posted, and a row is added to the core `bans` table for their last IP.

## Settings
| Setting | Description | Default |
|---|---|---|
| warns | Warnings before a ban | 1 |
| bans | Ban length in days | 1 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| warnings | Number of warnings | 0 |

## Hooks
- `superuser`: Warning Editor nav.
- `biotop`: Warn Player nav for user editors.
- `everyfooter`: registered but not handled.

## Database & files
Reads `accounts` and `module_userprefs`; inserts into `bans`.

## Notes
- The new count is calculated from the **admin's own** `warnings` pref + 1, not the target's, so a player's count never goes above 1 (with the default `warns` = 1 every warning becomes a ban).
- The ban is written with `banexpire` = the current time, so it expires immediately; the `bans` setting is never used. It also bans by IP only, which can hit other players on the same address.
- The warning page has no superuser check of its own; it relies on the navs only being offered to staff.
- Uses unquoted array keys (`$row[name]`, `$row[acctid]`), which are fatal errors on PHP 8.
- Warning and ban messages are posted to the public news.
