# Display charm in Bio

`classic-lotgd/biocharm.php` · **Category:** Moi · **Version:** 1.0 · **Author:** moi
**Requires:** None
**Source:** biocharm.zip from dragonprime-reborn.ca

## Summary
Meant to show a player's charm in their bio, but it shows the viewer's own charm instead.

## Resurrection compatibility
**Not planned for conversion.** It shows the viewer's charm, not the player's, and `charmdisplay` shows charm in the stats panel.

## What it does
- Adds a "Charm: N" line to every bio's stat list.

## Settings
None.

## Player preferences
None.

## Hooks
- `biostat`: prints the charm line.

## Database & files
None.

## Notes
- **Bug:** it prints `$session['user']['charm']` (the person viewing the bio), not the charm of the player whose bio is shown.
