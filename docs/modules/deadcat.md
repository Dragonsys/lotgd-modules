# Dead Cat

`classic-lotgd/deadcat.php` · **Category:** Graveyard Specials · **Version:** 1.4 · **Author:** Robert (maddrio.com)
**Requires:** None
**Source:** deadcat.zip from dragonprime-reborn.ca

## Summary
A tiny graveyard event: the dead player squashes something with a tombstone; if it was a cat, Ramius is pleased.

## Resurrection compatibility
**Not planned for conversion.** A tiny graveyard event that only changes a little favor with Ramius.

## What it does
- Graveyard event, chance 100. No choices. On 1–5:
  - 1–2: it was a cat: +1 torment (grave fight) and `minfav`–`maxfav` favour (default 3–8).
  - 3: nothing there.
  - 4–5: a big hairy bug, nothing happens.

## Settings
| Setting | Description | Default |
|---|---|---|
| name | Who grants the favour (display only) | Ramius |
| minfav | Minimum favour (1–25) | 3 |
| maxfav | Maximum favour (2–50) | 8 |

## Player preferences
None.

## Hooks
- Event hook `graveyard` – chance 100.

## Database & files
None.

## Notes
None.
