# Change Player

`classic-lotgd/changeplayer.php` · **Category:** General · **Version:** 1.0 · **Author:** Christian Rutsch
**Requires:** None
**Source:** changeplayer.zip from dragonprime-reborn.ca

## Summary
A developer utility, with no player-facing content. Other modules use it to queue changes to another player's account fields (add, set or multiply). The changes are applied the next time that player loads a page, so they are not overwritten by the player's own session.

## Resurrection compatibility
**Not planned for conversion.** A developer helper with no content of its own, and no module in this repo calls it.

## What it does
- Provides a function `changeplayer($acctid, $field, $value, $type)` that inserts a queued change. Types: `CP_ADD` (1, add), `CP_SET` (2, set), `CP_CHANGE` (4, multiply).
- On every page hit, the module loads any queued rows for the current player, applies them to `$session['user'][field]`, and deletes them.

## Settings
None.

## Player preferences
None.

## Hooks
- `everyhit`: applies and clears queued changes for the current player.

## Database & files
Creates table `changeplayer` (acctid, field, value, type); dropped on uninstall.

## Notes
- `changeplayer()` puts its arguments into SQL unescaped; calling modules must escape or cast values themselves.
- Runs one SELECT on every page load for every player.
- The function is only available if this module's file has been loaded (e.g. via `require_once("modules/changeplayer.php")` in the calling module).
