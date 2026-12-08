# Stripped-Down Friends List

`improbable-island/modules/friends.php` · **Category:** Social · **Version:** 2009-09-24 · **Author:** Dan Hall
**Requires:** None
**Source:** lotgd-archivist/Improbable-Island

## Summary
A popup that lists who is online, with their last-active time. Despite the name it has no friends list, and it registers no hooks, so nothing links to it unless another module or template does.

## What it does
- `runmodule.php?module=friends` opens a popup "Who's Online" table: name and `laston` of every unlocked account logged in within `LOGINTIMEOUT` seconds, most recent first.
- The old link code (a "Look around for other people" nav) is commented out, as is the install hook.

## Settings
None.

## Player preferences
None.

## Hooks
None (a `worldnav` hook is commented out).

## Database & files
Reads `accounts`.

## Notes
- `override_forced_nav` is set so the popup can be opened from any page; it takes no input, so this is safe.
- Runs on stock core.
