# Server Performance Statistics

`improbable-island/modules/serverload.php` · **Category:** Administrative · **Version:** 2009-10-28 · **Author:** Dan Hall
**Requires:** None
**Source:** lotgd-archivist/Improbable-Island

## Summary
Collects page-generation statistics by number of online players and by ten-minute time slice, and shows a public statistics page with CPU load, player counts and performance tables. It needs an Improbable Island core table and uses functions removed in PHP 7.

## What it does
- On every player login, logout and server new day it reads total page-generation time and page counts from `accounts_everypage`, works out the change since the last update, and adds it to:
  - `performance` – totals per number of online players, plus peak pages per second.
  - `performancetime` – totals per ten-minute slice of the day.
- The page `runmodule.php?module=serverload` (no login needed) shows:
  - CPU load averages from the shell command `uptime`.
  - Player counts: total, joined today, logged in today/this week, online, new players online.
  - Recent and all-time page-generation figures and pages per second.
  - Tables of average generation time by online-player count and by time of day, with coloured bars.
- Adding `&update=1` forces a statistics update.
- There is no link to the page from the game; it is reached by URL.

## Settings
| Setting | Description | Default |
|---|---|---|
| time | Total pagegen time since last update | 0 |
| count | Total page load count since last update | 0 |
| avg | Average page gen time since last update | 0 |
| lastupdate | Timestamp of last update | 0 |
| ltime | Total pagegen time at last update | 0 |
| lcount | Total page load count at last update | 0 |
| ldaytime | Total pagegen time at last game day | 0 |
| ldaycount | Total page load count at last game day | 0 |
| lnoobtime | Total pagegen time among new players at last update | 0 |
| lnoobcount | Total page load count among new players at last update | 0 |
| peakpps | Peak pages per second | 0 |

## Player preferences
None.

## Hooks
- `player-login`, `player-logout` – update the statistics.
- `newday-runonce` – update and reset the game-day baseline.

## Database & files
- Creates `performance` (numplayers, totaltime, totalpages, maxpps) and `performancetime` (timeslice, totaltime, totalpages). The uninstall function does not drop them.
- Reads `accounts` (gentime, gentimecount, laston, regdate, loggedin) and `accounts_everypage`, a table from Improbable Island's core that stock LotGD does not have.
- Runs the shell command `uptime` with `exec()`.

## Notes
- `allowanonymous` is set, so the page is open to anyone, logged in or not. It discloses server load and player activity figures, and anyone can trigger `update=1`, which skews the statistics. Restrict it (remove `allowanonymous` and add a superuser check) before enabling.
- Uses `split()`, removed in PHP 7, so the page is a fatal error on modern PHP; `date(U)` uses a bare constant, an error on PHP 8. `exec()` is often disabled on shared hosts.
- On stock core, `accounts_everypage` must be replaced with `accounts` for the update to work.
- Several settings (`time`, `count`, `avg`, `ldaytime`, `lnoob*`, `peakpps`) are never written.
