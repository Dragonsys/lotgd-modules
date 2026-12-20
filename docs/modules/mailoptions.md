# Mail Options

`classic-lotgd/mailoptions.php` · **Category:** Mail · **Version:** 1.0 · **Author:** Christian Rutsch
**Requires:** None
**Source:** mailoptions0.zip from dragonprime-reborn.ca

## Summary
Adds an "Options" page to the mail popup with one-click bulk actions: delete all, all system or all read messages, and mark all, system or player messages as read.

## What it does
- An "Options" link appears in the mail function bar. It shows a small table of links:
  - Delete all messages
  - Delete all system messages
  - Delete all read messages
  - Mark all messages as read
  - Mark all system messages as read
  - Mark all other (player) messages as read
- Each link runs the matching query on the player's own mailbox immediately and the normal inbox is shown. There is no confirmation step for the delete actions.

## Settings
None.

## Player preferences
None.

## Hooks
- `mailfunctions` (priority INT_MAX) – adds the "Options" link and runs the selected action from `opmailops` in the URL.

## Database & files
Deletes from or updates the core `mail` table, limited to `msgto` = the current player.

## Notes
- The file defines `OVERRIDE_FORCED_NAV` at the top level, so forced navigation is switched off on any request that loads this file (not only mail pages, but also e.g. the module manager reading its info).
- The bulk deletes are plain GET links with no confirmation or token; a misclick deletes the whole mailbox permanently.
- The options page calls `popup_footer()` inside the hook, ending the page early.
