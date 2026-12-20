# Atlantis Fishnet

`classic-lotgd/fishnet.php` · **Category:** Village · **Version:** 1.0 · **Author:** Kristen Fox, Eric Stevens
**Requires:** None
**Source:** fishnet.zip from dragonprime-reborn.ca

## Summary
A harmless village gag for a city named "Port Royal": a nautical display with a fishnet. Whoever examines it frees the previous victim and gets stuck in the net themselves. A reskin of the core "stocks" module.

## Resurrection compatibility
**Not planned for conversion.** A copy of `stocks`, which is not planned either, that only shows in a village named "Port Royal".

## What it does
- Only in the village description of the location "Port Royal" (hard-coded).
- If nobody is in the net, the description mentions the display with an "Examine Nautical Display" link. If someone else is stuck, it names them and offers the same link. If the player is the one stuck, they see a message about being entangled and gawked at.
- Clicking the link (`village.php?op=fishnet`) makes the player the new victim (stored in the `victim` setting) and, if someone was stuck, frees them. No rewards or penalties.
- Raises the `fishnetenter` hook when a player gets caught, so other modules can react.

## Settings
| Setting | Description | Default |
|---|---|---|
| victim | Account id of who is in the fishnet | (empty) |

## Player preferences
None.

## Hooks
- `village-desc`: description text, link, and handling of `op=fishnet` (it strips `op=fishnet` from the request URI).
- `dragonkill`, `namechange`: invalidate the cached victim name if the player is the victim.

## Database & files
No tables. Reads `accounts.name` (cached under data cache key `fishnet`).

## Notes
- The default `victim` is an empty string and the code compares with `== 0`. On PHP 8 `"" == 0` is false, so before the first catch the display shows an unnamed person "entangled"; it fixes itself after the first click.
- Only works if a city is literally named "Port Royal".
