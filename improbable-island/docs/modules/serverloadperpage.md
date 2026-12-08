# Server Load - Per Page

`improbable-island/modules/serverloadperpage.php` · **Category:** Administrative · **Version:** 2009-10-26 · **Author:** Dan Hall
**Requires:** None
**Source:** lotgd-archivist/Improbable-Island

## Summary
A profiling tool that records how long each script URL takes to generate and shows the averages in a table. It depends on a `footer-performance` hook that only Improbable Island's core fires, so on a stock 1.1.x server it would collect nothing.

## What it does
- On every page, the `footer-performance` hook passes the request URI and page generation time. The module cuts the URI at the `c=` counter parameter, keeps the first 100 characters, and adds one hit and the time to that URL's row in the `performancepage` table (creating the row if needed).
- `runmodule.php?module=serverloadperpage` shows a table of all recorded URLs sorted by hit count: total count, total time and average time per page, with a green/red bar (red when the average is over 1 second).
- There is no grotto link and no reset button. The page is opened by typing the URL.

## Settings
| Setting | Description | Default |
|---|---|---|
| time | Total pagegen time since last update | 0 |
| count | Total page load count since last update | 0 |
| avg | Average page gen time since last update | 0 |
| ltime | Total pagegen time at last update | 0 |
| lcount | Total page load count at last update | 0 |
| lnoobtime | Total pagegen time among new players at last update | 0 |
| lnoobcount | Total page load count among new players at last update | 0 |

None of these settings is read or written by the code.

## Player preferences
None.

## Hooks
- `footer-performance` – records the URL and generation time (Improbable Island core hook; not in stock 1.1.x).

## Database & files
- Creates table `performancepage` (id, page, totaltime, totalpages).

## Notes
- `"allowanonymous"=>"true"` is set and the run function has no superuser check, so anyone, even without logging in, can view the table at its URL.
- The stored URLs are printed with `rawoutput()` without escaping. A request URL containing HTML or script is stored and then rendered on the stats page (stored XSS against whoever views it).
- Uses `mysql_real_escape_string()`, which was removed in PHP 7.
- The table grows without limit; every distinct URL up to `c=` gets its own row.
