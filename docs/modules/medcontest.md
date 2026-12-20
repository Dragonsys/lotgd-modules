# Medallion Contest

`classic-lotgd/medcontest.php` · **Category:** PQcomp · **Version:** 2.22 · **Author:** Lonny Luberts
**Requires:** None
**Source:** medcontest98.zip from dragonprime-reborn.ca

## Summary
A server-wide scavenger hunt: players pay 2 gems to join, then randomly "find" medallions while clicking around the game and turn them in for points. At reset the top three split the pot of entry fees.

## What it does
- **Contest Corner** (village market nav): shows the all-time high score, the current pot (2 gems per entrant) and prizes (1st gets the pot minus 2nd and 3rd; 2nd 15%; 3rd 10%). Non-entrants with at least 2 gems can enter. Entrants see their score, a full scoreboard, and can turn in carried medallions (1 point each).
- **Finding medallions**: on every page hit (except mail, MOTD, petitions, grotto and user editor) by a living entrant, there is a chance to find a medallion if the page differs from the last two pages where one was found. Each day the player gets a quota (`medfind`, random 75%–100% of `medallionmax`); the per-hit chance is roughly `medallionmax - medfind` percent, so it rises as the quota is used. Players can carry at most 5; finds beyond that are wasted (and still printed).
- **Charstats**: entrants see a "Medallions" inventory row as 6 medallion icons (or a number if the `user_stat` pref is on, for screen readers).
- **Leader display**: the current leader's name is shown in every village description, and on the login page if `indexstats` is on.
- **Reset**: manually from the grotto (only for players whose `administrate` pref is set), or automatically on a new day once `resettimer` days have passed since `lastreset` (if `autoreset` is on). Reset pays out gems to the top three by direct `accounts` update, sends them system mail and news, then deletes all contest prefs except `administrate`.
- **Install**: copy `medallion.gif` and `medallionclear.gif` from `modules/medcontest/images/` into the game's `images/` folder.

## Settings
| Setting | Description | Default |
|---|---|---|
| medallionmax | Max medallions per game day (99 max) | 12 |
| medconthigh | High score | (blank) |
| medconthighid | High score user ID | (blank) |
| autoreset | Use auto reset | 0 |
| resettimer | How long to run contest for auto reset (4, 7, 14, 21, 28 days) | (none) |
| lastreset | Last reset date | 2005-01-01 |
| resettimeofday | Hour of day to perform reset | (none) |
| indexstats | Show leader on login screen | 1 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| medallion | Medallions in possession | 0 |
| medhunt | Joined medallion contest | 0 |
| medpoints | Current score | 0 |
| medfind | Medallions findable today | 0 |
| lastloc | Last player location | (blank) |
| seclastloc | Second from last player location | (blank) |
| administrate | Admin/moderator access (shows grotto link) | 0 |
| user_stat | Show numerical stat (JAWS compatibility) | 0 |

## Hooks
- `charstats` – medallion inventory row.
- `newday` – sets the daily find quota; runs auto reset when due.
- `village` – Contest Corner link.
- `everyhit` – random medallion finds.
- `superuser` – "Medallion Contest" link for admins with the pref.
- `village-desc` – shows the leader.
- `index` – shows the leader on the login page.

## Database & files
No tables of its own; queries `module_userprefs` and `accounts` directly. Run code is in `modules/lib/medcontest.php`; reset logic in `modules/lib/medcontest_func.php`. Images in `modules/medcontest/images/`. Output includes a credit link to pqcomp.com.

## Notes
- The reset news items use an undefined `$medpoints`, so the medallion count is blank. The all-time record check uses an undefined `$settings` and writes to core game settings (`savesetting`) instead of the module settings.
- The auto-reset date comparison builds the cutoff with format `h:m:s` (12-hour clock, month instead of minutes) and compares strings, so reset timing is only approximate.
- Reset only pays and mails if there are at least three scorers; with fewer it still writes news/mails for empty rows.
- The leader lookup runs two queries on every village page view and on the login page.
- The everyhit hook runs on every page load for entrants.
