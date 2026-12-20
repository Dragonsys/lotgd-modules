# Clan News

`classic-lotgd/clannews.php` · **Category:** Clan · **Version:** 0.1 · **Author:** dying
**Requires:** None

## Summary
Shows the latest news items about a clan's members in that clan's hall.

## What it does
In the clan hall, lists the most recent `maxevents` news entries (default 5) involving any current member of the player's clan, under "Recent News for <clan>", translated the same way as the daily news page.

## Settings
| Setting | Description | Default |
|---|---|---|
| maxevents | Maximum number of news events to display (0–25) | 5 |

## Player preferences
None.

## Hooks
- `clanhall` – prints the clan's recent news.

## Database & files
None; reads `news` joined with `accounts`.

## Notes
- **Bug:** inside the loop the hook's `$args` variable is overwritten with each news item's arguments, and that is what the hook returns. If any shown news item has arguments, the `clanhall` hook args passed on to later modules/core are replaced with that array.
- The settings header is written `, title` with a leading space.
