# Billboard

`classic-lotgd/billboard.php` · **Category:** Inn · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** None
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
A notice board in the inn where each player can pin one short offer per game day. Posts expire after a set number of days, and there is a chat area under the board.

## What it does
- The inn description mentions the billboard; the inn nav gets **Walk over to the Billboard**.
- The board lists all posts newest first: author name (with a mail link), subject and body. Authors and users with SU_EDIT_COMMENTS see a "Take down post" link.
- **Post on the board:** subject up to 50 and body up to 250 characters (HTML stripped). One post per game day; after posting the nav is greyed out. Taking a post down does not give a new post.
- Posts older than `expiry` days (default 7) are deleted whenever any player gets a new day.
- A commentary section "Billboard" ("Chat about the offers") sits under the board and appears in the moderation list.

## Settings
| Setting | Description | Default |
|---|---|---|
| expiry | Days for posts to expire | 7 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| posted | Has posted today | 0 |

## Hooks
- `inn-desc` – description line.
- `inn` – nav to the board.
- `moderate` – adds the Billboard chat to moderation.
- `newday` – resets `posted`, deletes expired posts.

## Database & files
- Creates table `billboard` (id, acctid, subject, body, sent). Not dropped on uninstall.
- Uses `images/newscroll.GIF` for the mail link.
- Provides a `Billboard` module hook on the board page.

## Notes
- POST data is sanitised and escaped before insert, and output goes through the colour-code encoder.
- The take-down `id` from the URL goes into SQL unquoted; only offered links pass the nav check, so this relies on nav flow rather than re-checking ownership.
