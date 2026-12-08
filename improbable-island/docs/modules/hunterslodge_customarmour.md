# Hunter's Lodge: Custom Armour

`improbable-island/modules/hunterslodge_customarmour.php` · **Category:** Lodge IItems · **Version:** 2010-08-19 · **Author:** Dan Hall
**Requires:** iitems (Improbable Island), mysticalshop (for the `mysticalshop-buy` hook)
**Source:** lotgd-archivist/Improbable-Island

## Summary
Lets a player give their armour a custom name of up to 25 characters, kept across armour purchases and new days. Opened by using a Hunter's Lodge item (`hunterslodge_customarmour`, or `_permanent` for unlimited use).

## What it does
- Opened from an iitems Lodge item as `runmodule.php?module=hunterslodge_customarmour&op=change&context=…` (`free=1` for the permanent item). `context` (village, forest, worldmap, lodge) sets the "go back" link.
- **change**: text box (25 characters) prefilled with the current custom name; leaving it blank returns to game-supplied names.
- **confirm**: strips backticks (no colour codes), runs `comment_sanitize()`, cuts to 25 characters and shows a preview.
- **set**: stores the name in `customarmour` and sets the player's armour name to it (blank clears the pref; the current armour name stays until the next change). Unless `free`, one `hunterslodge_customarmour` item is removed.
- On each new day and after buying from the Equipment Shop (`mysticalshop-buy`), the custom name is reapplied.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| customarmour | The player's custom armour name | (empty) |

## Hooks
- `newday`: reapplies the custom armour name.
- `mysticalshop-buy`: reapplies it after buying armour.

## Database & files
Includes `modules/iitems/lib/lib.php`. Needs iitems items `hunterslodge_customarmour` and `hunterslodge_customarmour_permanent` (the comments say not to give them `destroyafteruse`).

## Notes
- The cleaned name travels to the `set` step in the link query string; forced navigation stops tampering.
- The `iitems-use-item` hook that used to open the page is commented out; the entry link must come from the item definition.
- Only the armour name changes; defence is unaffected.
