# Kill a Foe

`classic-lotgd/killfoe.php` · **Category:** Shades · **Version:** 1.0 · **Author:** Colin Harvie
**Requires:** None (needs a core file edit, see below)
**Source:** killfoe.zip from dragonprime-reborn.ca

## Summary
Adds a Ramius favor in the graveyard: for `favor` points (default 500) a dead player can have Ramius kill any other player.

## Resurrection compatibility
**Not planned for conversion.** It needs a core file edit and is easily abused.

## What it does
- When the player asks Ramius about the worth of their soul and has at least `favor` favor, a "Kill a foe" nav appears.
- The player searches by name (fuzzy match, up to 100 results) and picks a target. The target is set dead with 0 HP, the cost is deducted, a news line is added and the target gets a system mail naming who asked.
- **Install step** (from `modules/killfoe/Readme.txt`): `graveyard.php` must call `modulehook("favors")` just before the end of the `op=="question"` block. Without that edit the nav never appears.

## Settings
| Setting | Description | Default |
|---|---|---|
| favor | Amount of favor needed to kill a foe | 500 |

## Player preferences
None.

## Hooks
- `favors` – custom hook (from the core edit) that adds the nav.

## Database & files
Updates `accounts` (`alive`, `hitpoints`) directly. `modules/killfoe/Readme.txt` describes the core edit.

## Notes
- No limits on the target: staff, players of any level, the player themselves, or players already dead. There is no daily limit beyond the favor cost.
- A target who is online at the time may not actually die: their next page save writes their in-session `alive`/`hitpoints` back over the change.
- `alive` is set to the string `'false'`, which MySQL stores as 0 in non-strict mode but rejects in strict mode (the kill then silently fails after favor is spent).
- `$favortoheal` is undefined in the "Restore Your Soul" nav label, so the cost shows blank.
- Player names and levels are passed to `output()` as format strings.
