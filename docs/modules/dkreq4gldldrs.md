# Dragon kill requirement for guild leaders

`classic-lotgd/dkreq4gldldrs.php` · **Category:** Clan · **Version:** 20070207 · **Author:** Sixf00t4
**Requires:** None
**Source:** dkreq4gldldrs.zip from dragonprime-reborn.ca

## Summary
Prevents players with too few dragon kills from founding a new clan.

## What it does
- On clan pages, if the player has fewer than `dkreq` dragon kills (default 3), the core "apply for a new clan" link (`clan.php?op=new`) is blocked and replaced with a link to a page that tells them they are still a farmboy, with a link back to the clans.

## Settings
| Setting | Description | Default |
|---|---|---|
| dkreq | Dragon kills required to create a new guild | 3 |

## Player preferences
None.

## Hooks
- `footer-clan` – blocks the new-clan link and adds the replacement nav.

## Database & files
None.

## Notes
- The switch uses `case footer-clan:` without quotes (two undefined constants subtracted). On PHP 7 this only works by accident through loose comparison; on PHP 8 undefined constants are a fatal error, so every clan page fails.
- Uses the short `<?` open tag.
