# Hunter's Lodge: Custom Colours

`improbable-island/modules/hunterslodge_customcolours.php` · **Category:** Lodge IItems · **Version:** 2010-08-19 · **Author:** Dan Hall
**Requires:** iitems (Improbable Island)
**Source:** lotgd-archivist/Improbable-Island

## Summary
Lets a player recolour their character name with colour codes (same letters, max 30 characters including codes). Opened by using a Hunter's Lodge item (`hunterslodge_customcolours`, or `_permanent`).

## What it does
- Opened from an iitems Lodge item as `runmodule.php?module=hunterslodge_customcolours&op=change&context=…` (`free=1` for the permanent item). `context` sets the "go back" link.
- **change**: shows the current base name raw and rendered, and a text box (max 30).
- **confirm**: removes `` `0 ``, `` `b ``, `` `i ``, `` `n ``, `` `c ``, `` `H ``, `` `w ``; rejects the name if, with codes stripped, it is not the same letters as the current name (case-insensitive) or if it is longer than 30 characters. Otherwise shows a preview and a "Set" link.
- **set**: applies the name with `change_player_name()` and, unless `free`, removes one `hunterslodge_customcolours` item.

## Settings
None.

## Player preferences
None.

## Hooks
None.

## Database & files
Needs iitems items `hunterslodge_customcolours` and `hunterslodge_customcolours_permanent`. Uses `lib/names.php` and `lib/sanitize.php`.

## Notes
- **Bug:** `namecolour_form()` uses an undefined `$free`, so the form posts with `free=` empty. After the first preview, holders of the permanent item are treated as non-free and the module tries to delete a consumable item they may not have.
- The posted name is echoed back into the input's `value='…'` attribute unescaped (self-only reflected XSS).
- Calls `has_item()`/`delete_item()` without including the iitems lib.
- The name logic uses only stock `lib/names.php` functions; outside iitems it would need its own entry link and payment.
