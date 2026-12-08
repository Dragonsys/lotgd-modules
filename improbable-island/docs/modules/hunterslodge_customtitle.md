# Hunter's Lodge: Custom Title

`improbable-island/modules/hunterslodge_customtitle.php` · **Category:** Lodge IItems · **Version:** 2010-08-24 · **Author:** Dan Hall
**Requires:** iitems (Improbable Island)
**Source:** lotgd-archivist/Improbable-Island

## Summary
Lets a player set a custom title (with colour codes) in front of their name. Opened by using a Hunter's Lodge item (`hunterslodge_customtitle`, or `_permanent`).

## What it does
- Opened from an iitems Lodge item as `runmodule.php?module=hunterslodge_customtitle&op=change&context=…` (`free=1` for the permanent item). `context` sets the "go back" link.
- **change**: shows the current title raw and rendered, and a text box (maxlength 25).
- **confirm**: removes newlines, `` `c ``, `` `H ``, `` `w ``, `` `b ``, `` `i ``, `` `n `` and HTML (`sanitize_html`); an empty title becomes `` `0 ``. Shows the title and full name as a preview.
- **set**: sets `ctitle` and rebuilds the name with `change_player_ctitle()`; unless `free`, removes one `hunterslodge_customtitle` item.

## Settings
None.

## Player preferences
None.

## Hooks
None (an `iitems-use-item` hook is commented out).

## Database & files
Needs iitems items `hunterslodge_customtitle` and `hunterslodge_customtitle_permanent`. Uses `lib/names.php` and `lib/sanitize.php`.

## Notes
- **No server-side length limit:** the 25-character limit is only the input's `maxlength`; a crafted POST can submit a much longer title, which then goes into the player's name.
- **Bug:** the preview form posts without `free`, so after the first preview permanent-item holders are treated as non-free and the module tries to delete a consumable item.
- Calls `has_item()`/`delete_item()` without including the iitems lib.
- The title logic uses stock `lib/names.php`; outside iitems it would need its own entry link and payment.
