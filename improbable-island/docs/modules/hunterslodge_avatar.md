# Hunter's Lodge: Avatar

`improbable-island/modules/hunterslodge_avatar.php` · **Category:** Lodge · **Version:** 2010-08-24 · **Author:** Dan Hall
**Requires:** iitems (Improbable Island; for `has_item()`/`delete_item()` and the Lodge item that opens this page)
**Source:** lotgd-archivist/Improbable-Island

## Summary
Lets a player upload a small picture (max 100×100 px, 100 KB, .jpg or .png) that is shown on their bio page. On Improbable Island it is opened by using a Hunter's Lodge item; the upload check is weak, so review it before enabling.

## What it does
- The page is opened from an iitems Lodge item as `runmodule.php?module=hunterslodge_avatar&op=change&context=…` (with `free=1` for the permanent version); the links themselves are in the item definitions, not in this repo. `context` (village, forest, worldmap, lodge) sets the "go back" link.
- **change**: upload form with the rules (no NSFW or stolen art).
- **confirm**: checks that a file was uploaded, its name ends in .jpg/.png, and it is at most 102,400 bytes; saves it as `images/avatars/<YmdHs><login><ext>`; if `getimagesize()` reports at most 100×100 it shows a preview and a "Set Avatar" link.
- **set**: stores the path in the `avatar` pref and, unless `free`, deletes one `hunterslodge_avatar` item.
- **Bio**: on `biotop` the avatar is shown left-aligned at the top of the player's bio.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| avatar | URL of the avatar | (empty) |

## Hooks
- `biotop`: shows the avatar on the bio page.

## Database & files
Writes uploaded files into `images/avatars/` (must exist and be writable by the web server). commentaryicons_physdesc also reads this module's `avatar` pref.

## Notes
- **Upload check:** only the file name extension is checked. If `getimagesize()` fails (the file is not an image), width and height are read as 0 and the "too big" check passes, so any file under 100 KB named `.png`/`.jpg` is stored in the web root. The extension check keeps it from running as PHP, but content is not validated.
- Files that fail the pixel check, and old avatars, are never deleted.
- `$error` is undefined, so the status line from `$errors[$error]` is empty; `debug()` dumps POST and `$_FILES`.
- Calls `has_item()`/`delete_item()` without including `modules/iitems/lib/lib.php`; it relies on iitems having loaded it already.
- The upload file name includes the player's login name, which is exposed in the image URL.
