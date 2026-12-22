# Chat Combat

`classic-lotgd/chatcombat.php` · **Category:** Village · **Version:** 1.0 · **Author:** Maynard Price, modeled after Fighting Zone Chatroom by Oliver Brendel
**Requires:** None
**Source:** chatcombat.zip from dragonprime-reborn.ca

## Summary
Three role-play chat rooms for "typed" combat. No game mechanics, only commentary areas.

## Resurrection compatibility
**Not planned for conversion.** I'm not converting the Chat Combat rooms.

## What it does
- Village nav "Chat Combat" (gate section) in every village.
- Three arenas, each with a short description and its own commentary area (20 lines, "yells"):
  - Main Arena (section `chatcombat1`)
  - Space Arena (`chatcombat2`)
  - Alternate Dimension (`chatcombat3`)

## Settings
None.

## Player preferences
None.

## Hooks
- `village`: Chat Combat nav.

## Database & files
Commentary sections `chatcombat1`, `chatcombat2`, `chatcombat3`.

## Notes
- The sections are not added to the moderation list (no `moderate` hook), so moderators must find them through the general commentary view.
