# Guest Book

`classic-lotgd/guestbook.php` · **Category:** Account · **Version:** 0.0.1 · **Author:** Stephen Kise
**Requires:** None
**Source:** lotgd-archivist/lotbd-modules (src)

## Summary
An unfinished stub from Legend of the Blue Dragon (a modernised LotGD fork) meant to add a guestbook to player bios. It contains only module info and an install function; nothing works. Do not enable it.

## Resurrection compatibility
**Not planned for conversion.** Unfinished stub that does nothing.

## What it does
Nothing yet. The comments in `guestbook_install()` describe the plan: a guestbook table, a slideshow of recent entries on a player's bio, a nav to post an entry, a mail to the bio owner on new entries, and deletion by staff or the owner. None of this is implemented.

## Settings
| Setting | Description | Default |
|---|---|---|
| recent | Recent guestbook transactions (view only) | [] |

## Player preferences
None.

## Hooks
- `bioinfo` – registered, but the module has no `guestbook_dohook()` function, so nothing happens there.

## Database & files
None. The table mentioned in comments is never created.

## Notes
- There is no `_dohook` and no `_uninstall` function. With the module active, the core will try to call the missing `guestbook_dohook` whenever a bio is viewed.
