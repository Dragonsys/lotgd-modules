# Bio Chat

`improbable-island/modules/biochat.php` · **Category:** Social · **Version:** 2009-11-10 · **Author:** Dan Hall
**Requires:** None
**Source:** lotgd-archivist/Improbable-Island

## Summary
Gives every player's bio page its own small chat area ("Natter feed") where others can leave messages, and shows players how many unread messages are on their own bio.

## What it does
- **Bio page:** at the end of each bio, shows "<name>'s Natter feed" as a commentary section `bio-<acctid>` (25 lines). Anyone viewing the bio can post.
- Counts the comments in that section and stores it as the bio owner's `total`. When players view their own bio, `seen` is set to the total.
- **Commentary areas:** under the chat box, shows a "View my Bio" link with "(N unread Natters)" when `seen` differs from `total`. Not shown on the player's own bio page or in `global_banter`.
- Remembers where the player came from (`ret`) and offers "Go right back to where you came from" so a player who clicks through several bios can return to the original page.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| seen | Messages seen since last check | 0 |
| total | Total messages in this player's Bio | 0 |
| lastplace | The place where the player started looking at Bios | (empty) |

## Hooks
- `bioend` – shows the Natter feed, updates counts, adds the return nav.
- `commentaryoptions` – "View my Bio" link with unread count.

## Database & files
Uses the core `commentary` table (sections `bio-<acctid>`).

## Notes
- Needs core features stock 1.1.x lacks: the `commentaryoptions` hook and `buildcommentarylink()` come from Improbable Island's commentary library. Stock core has `bioend`, so the bio feed part could be adapted with small changes.
- The `ret` value stored in `lastplace` comes from the query string; forced navigation keeps players from editing it.
- The unread count only updates when someone opens the bio, so new posts are counted only after a bio view.
