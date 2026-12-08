# Hunter's Lodge: Named Mount

`improbable-island/modules/hunterslodge_namedmount.php` · **Category:** Lodge IItems · **Version:** 2010-08-25 · **Author:** Dan Hall
**Requires:** None declared (needs Improbable Island's core item system, its stables and bio hooks, and the `hunterslodge_namedmount` items)
**Source:** lotgd-archivist/Improbable-Island

## Summary
A Lodge item that lets a player give their mount a personal name, shown as "Name the Mount Type" in the stables and on their bio.

## What it does
- Reached from the item (`hunterslodge_namedmount` or the permanent `hunterslodge_namedmount_permanent`) via `runmodule.php?module=hunterslodge_namedmount&op=change&context=...`; `context` selects the return link (village, forest, world map, Lodge).
- **change** – form for a name up to 25 characters; blank removes the name.
- **confirm** – runs `comment_sanitize()`, trims to 25 characters, previews "Name the Mount".
- **set** – saves the `mountname` pref; unless `free=1` (permanent item), one `hunterslodge_namedmount` item is deleted.
- The `stable-mount` and `bio-mount` hooks rewrite the displayed mount name to "Name `0the BaseName".

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| mountname | The player's mount name | (empty) |

## Hooks
- `stable-mount` – rewrites `$playermount['mountname']` and sets `newname` for the current player.
- `bio-mount` – same rewrite for the mount shown on a player's bio.

## Database & files
No tables. Uses II core item functions `has_item()` and `delete_item()` (not in this repo).

## Notes
- `stable-mount` and `bio-mount` are Improbable Island core hooks, not stock 1.1.x ones; stock servers would need core edits.
- The change form pre-fills from an undefined `$race` variable instead of the saved name, so the box is always empty.
- Unlike the custom weapon module, backticks are not stripped, so colour codes are allowed in mount names.
- On the confirm page `$playermount` is not loaded, so the preview's mount type may be blank.
- Missing or unknown `context` leaves `$backlink` undefined.
