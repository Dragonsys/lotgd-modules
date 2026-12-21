# Most Recent Accounts

`classic-lotgd/recentaccounts.php` · **Category:** General · **Version:** 0.1 · **Author:** Chris Vorndran
**Requires:** None
**Source:** recentaccounts.zip from dragonprime-reborn.ca

## Summary
Adds a "Most Recent Accounts" page linked from the Warrior List, listing the newest characters that have no dragon kills yet and are still young. Useful for welcoming new players.

## Resurrection compatibility
**Not planned for conversion.** It only lists the newest young characters on a page linked from the Warrior List.

## What it does
- **Warrior List** footer: "Most Recent Accounts" link.
- The page lists up to `howmany` (default 25) accounts with 0 dragon kills and age (game days) at most `agetop` (default 5), newest account id first: number, name, level, race and sex.
- Logged-in viewers also get a mail icon and a bio link for each entry.
- Nav back to the Warrior List, and to the village or Shades for logged-in players.
- Marked `allowanonymous`, so logged-out visitors can open the page (via the logged-out Warrior List).

## Settings
| Setting | Description | Default |
|---|---|---|
| agetop | Maximum age (days) before players drop off the list | 5 |
| howmany | How many to show | 25 |

## Player preferences
None.

## Hooks
- `footer-list` — adds the link.

## Database & files
Reads `accounts`.

## Notes
- Locked/banned accounts are not excluded.
- Player names are passed through `output()` rather than `output_notl()`, so names go through translation and `%` characters in names can garble the line.
