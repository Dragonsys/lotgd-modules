# Keep Favor

`classic-lotgd/keepfavor.php` · **Category:** Dragonkill · **Version:** 1.1 · **Author:** Jigain To'lerean
**Requires:** None
**Source:** keepfavor.zip from dragonprime-reborn.ca

## Summary
A tiny module that lets players keep their favor with Ramius (`deathpower`) through a dragon kill instead of having it reset.

## Resurrection compatibility
**Not planned for conversion.** The game already decides what a dragon kill keeps, so a second setting for favor would only overlap with it. I removed the converted copy.

## What it does
When a player kills the dragon, core resets most account fields. This module adds `deathpower` to the list of preserved fields, so favor carries over. No player-visible interface.

## Settings
None.

## Player preferences
None.

## Hooks
- `dk-preserve` – marks `deathpower` as preserved.

## Database & files
None.

## Notes
- The file starts with the short tag `<?` instead of `<?php`. On servers with `short_open_tag` off (the default in modern PHP) the code is not parsed and the module will not load.
