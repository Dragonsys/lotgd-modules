# Bio: Last On

`classic-lotgd/bio_laston.php` · **Category:** General · **Version:** 1.0 · **Author:** Chris Vorndran, idea by Robert
**Requires:** None
**Source:** bio_laston.zip from dragonprime-reborn.ca

## Summary
Adds a "Last On" line to player bios showing when that player was last online, as a relative date (e.g. "2 days").

## Resurrection compatibility
**Not planned for conversion.** It only adds a Last On line to bios; the Warrior List already shows when a player was last on.

## What it does
- In a bio's stat list it prints `Last On: <relative date>` using the viewed player's `laston` field and core `relativedate()`.

## Settings
None.

## Player preferences
None.

## Hooks
- `biostat`: prints the line.

## Database & files
Uses core `lib/datetime.php`.

## Notes
- Reads the global `$target` set by `bio.php`.
