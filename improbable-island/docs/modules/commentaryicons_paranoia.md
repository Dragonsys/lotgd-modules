# Commentary Icons: Paranoia

`improbable-island/modules/commentaryicons_paranoia.php` · **Category:** Commentary Icons · **Version:** 2010-06-24 · **Author:** Dan Hall
**Requires:** None
**Source:** lotgd-archivist/Improbable-Island

## Summary
A prank module: while active, every comment in every chat area is displayed as "You're gonna die, <your name>." It makes chat unusable and is only meant for a short joke or test.

## What it does
- Before comments are formatted, replaces the text of every comment with "You're gonna die, " followed by the viewing player's name.
- Comments in the database are not changed; disabling the module restores normal display.

## Settings
None.

## Player preferences
None.

## Hooks
- `commentbuffer-preformat` – overwrites every comment's text.

## Database & files
None.

## Notes
- Needs Improbable Island's commentary rewrite (`commentbuffer-preformat`); stock 1.1.x has no such hook.
- Affects all players and all sections at once; there is no setting to limit it.
