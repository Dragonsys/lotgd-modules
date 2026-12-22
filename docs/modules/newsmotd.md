# MotD on News Page

`classic-lotgd/newsmotd.php` · **Category:** General · **Version:** 0.15 · **Author:** Chris Vorndran
**Requires:** None
**Source:** Module Packs__modules_all.zip from dragonprime-reborn.ca

## Summary
Shows the most recent Message of the Day at the top of the Daily News page.

## Resurrection compatibility
**Not planned for conversion.** All it does is show the newest MOTD on the news page.

## What it does
- At the top of news.php shows "Most Recent MotD" with title, author and date, then the MotD body.
- If the latest MotD is a poll, it says so and optionally links to motd.php as a pop-up or full page (`link`).
- With `diout` on, it is shown only to logged-in users.

## Settings
| Setting | Description | Default |
|---|---|---|
| diout | Display for logged-in users only | 1 |
| link | MotD link after poll message (0 No, 1 Popup, 2 Full page) | 1 |

## Player preferences
None.

## Hooks
- `header-news`: prints the MotD.

## Database & files
Reads core `motd` and `accounts` tables.

## Notes
- In the logged-in-only branch the link check is `if (link)` instead of `== 1`, so "Full Page" still produces the pop-up link.
- Runs two queries on every news page view and prints a heading even when there is no MotD.
