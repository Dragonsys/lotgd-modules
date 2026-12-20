# City News

`classic-lotgd/citynews.php` · **Category:** Village · **Version:** 1.1 · **Author:** Robert, based on dying Clan News
**Requires:** None
**Source:** Cities__citynews0.zip from dragonprime-reborn.ca

## Summary
Shows the most recent game news item(s) and the time until the next game day in the village description, and the new-day timer in the Shades.

## Resurrection compatibility
**Not planned for conversion.** The game already shows the time to the next new day in the page footer.

## What it does
- **Village description**: if `newdaytime` is on, "Next new game day in: Xh, Ym, Zs (real time)". Then "Recent News:" with the latest `maxevents` news entries (default 1, max 5).
- **Shades**: the same new-day timer if `newdaytime2` is on.
- The news is shown in every village; `cityloc` is kept in sync on village renames but is not used to limit where the news appears.

## Settings
| Setting | Description | Default |
|---|---|---|
| maxevents | Maximum number of news events to display (1–5) | 1 |
| cityloc | Which city the news appears in (not used) | capital |
| newdaytime | Show time till new day in the village | 1 |
| newdaytime2 | Show time till new day in the Shades | 1 |

## Player preferences
None.

## Hooks
- `changesetting`: follows a rename of `cityloc`.
- `village-desc`: timer and news.
- `shades`: timer.

## Database & files
Reads the `news` table.

## Notes
- The loop reuses the variable `$args` for each news item's arguments, so the hook returns a news argument array instead of the village's own arguments when a news item has arguments.
- The timer is formatted with `date()` on a number of seconds, so the hour can be off by the server's time-zone offset (core uses `gmdate()` for this).
