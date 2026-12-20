# Clan Commentary Overview

`classic-lotgd/clancommentaryoverview.php` · **Category:** Administrative · **Version:** 0.1 · **Author:** dying
**Requires:** None

## Summary
Moderation helper that shows the most recent chat from every clan hall on one page, so staff with clan-moderation rights do not have to open each clan separately.

## What it does
- For staff with the Moderate Clans flag, adds "Clan Commentary Overview" under "Clan Halls" on the comment moderation page.
- The page lists, for each clan that has comments, the clan name (linked to that clan's moderation page) and its last `numcomments` comments (default 20), oldest first, with timestamps per the viewer's preferences, the author's clan tag and name, and emotes formatted.
- The nav menu lists every clan hall for direct moderation, and there is a Refresh button.
- Deleting/banning is not done here; use the per-clan moderation links.

## Settings
| Setting | Description | Default |
|---|---|---|
| numcomments | Recent comments shown per clan (0–50) | 20 |

## Player preferences
None.

## Hooks
- `header-moderate` – adds the overview link for clan moderators.

## Database & files
None; reads `clans`, `commentary`, `accounts`.

## Notes
- The run page itself does not check the superuser flag; it relies on the nav link only being shown to clan moderators.
- Runs two extra queries per comment (author and clan tag), which can be slow with many clans.
- The settings header is written `, title` with a leading space.
