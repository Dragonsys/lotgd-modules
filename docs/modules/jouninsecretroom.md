# Jounin Secret Room (Chatroom)

`classic-lotgd/jouninsecretroom.php` · **Category:** Gypsy · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** None
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
Two private chat rooms behind the gypsy's tent for players with 8+ dragon kills ("Jounin" rank on Shinobi Legends). In this version the rooms are closed and only show a notice.

## Resurrection compatibility
**Not planned for conversion.** A copy of `clanleadersecretroom` gated by dragon kills, and its rooms never open because of a bug.

## What it does
- At the gypsy, players with at least 8 DKs see "Secret Conversation Room #1" and "#2".
- Each room currently shows a barmaid saying the rooms were closed by the kage, with a link back to the gypsy.
- The original chat (commentary sections `jouninsecretroom-1` / `-2`) is still in the code after `page_footer()` and never runs.

## Settings
None.

## Player preferences
None.

## Hooks
- `gypsy` (priority 50) – adds the room links for 8+ DKs.

## Database & files
None.

## Notes
- To reopen the rooms, remove the "closed" block and its first `page_footer()` call in `jouninsecretroom_run()`.
