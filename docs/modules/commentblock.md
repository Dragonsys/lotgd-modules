# commentblock Module

`classic-lotgd/commentblock.php` · **Category:** Administrative · **Version:** 1.1 · **Author:** Shannon Brown
**Requires:** None
**Source:** commentblock.zip from dragonprime-reborn.ca

## Summary
Cuts down moderation work on small servers (originally for tournament play) by hiding some social areas: the Curious Rock and clan halls in the village, the inn's conversation area, and the Grassy Field and Dark Horse Tavern chats.

## Resurrection compatibility
**Not planned for conversion.** It hides the Curious Rock, the clan halls and a few chat areas, and its `clanblock` setting is wired to the wrong nav. I removed the converted copy.

## What it does
- **Village**: removes the "Curious Rock" (`rock.php`) and the clan halls (`clan.php`) navs.
- **Inn**: removes "Converse with patrons" when `clanblock` is on.
- Blocks the commentary areas `grassyfield` and `darkhorse` (via the `blockcommentarea` hook, where supported).

## Settings
| Setting | Description | Default |
|---|---|---|
| clanblock | Block Clans Nav? | 1 |

## Player preferences
None.

## Hooks
- `village`: blocks rock and clan navs.
- `inn`: blocks the inn conversation nav.
- `blockcommentarea`: blocks the two sections.

## Database & files
None.

## Notes
- The `clanblock` setting is wired to the wrong nav: it switches the inn conversation, while the clan hall nav is always blocked.
- Only navs are hidden; the pages themselves are not blocked if reached another way (e.g. existing links elsewhere).
