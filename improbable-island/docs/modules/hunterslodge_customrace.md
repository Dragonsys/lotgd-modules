# Hunter's Lodge: Custom Race

`improbable-island/modules/hunterslodge_customrace.php` · **Category:** Lodge IItems · **Version:** 2010-08-19 · **Author:** Dan Hall
**Requires:** iitems and the Improbable Island commentary system (`postcomment` hook with icons)
**Source:** lotgd-archivist/Improbable-Island

## Summary
Lets a player set a custom race name (up to 25 characters) that appears as the mouseover of a special race icon next to their commentary posts. The actual race is unchanged. Tied to the Island's commentary icons.

## What it does
- Opened from an iitems Lodge item as `runmodule.php?module=hunterslodge_customrace&op=change&context=…` (`free=1` for the permanent item). `context` sets the "go back" link.
- **change**: text box (25) prefilled with the current custom race; blank returns to the normal race.
- **confirm**: strips backticks, runs `comment_sanitize()`, cuts to 25 characters, previews.
- **set**: stores the `customrace` pref and, unless `free`, removes one `hunterslodge_customrace` item.
- **Commentary** (`postcomment`, priority 100): if a custom race is set, the comment's race icon becomes `images/icons/races/customrace.png` with mouseover "Male/Female <custom race>".

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| customrace | The player's custom race | (empty) |

## Hooks
- `postcomment` (priority 100, Island commentary hook): replaces the race icon.

## Database & files
Needs `images/icons/races/customrace.png` (not in this repo) and iitems item `hunterslodge_customrace` (plus a permanent variant).

## Notes
- Calls `has_item()`/`delete_item()` without including the iitems lib.
- Emilybundle and commentaryicons_customrace set a related `permanent` pref in `commentaryicons_customrace`, a separate module.
- Not usable on stock core: stock has no `postcomment` icon structure.
