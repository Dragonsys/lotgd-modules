# Avatars in PvP

`classic-lotgd/pvpavatars.php` · **Category:** Clan · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** avatar 1.01 (JT Traub, modified by Oliver Brendel, Core >1.1.1)
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
Shows the defender's validated avatar picture at the top of the PvP fight page.

## Resurrection compatibility
**Not planned for conversion.** It needs `avatar`, which is not planned.

## What it does
- On `pvp.php` when attacking (`act=attack`) or fighting (`op=fight`), it reads the current enemy from the player's badguy data (old single-enemy or 1.1.1+ `enemies` format). If that player has a validated avatar in the avatar module, the image is shown centered.
- If the avatar module's `restrictsize` is on, the image size is checked server-side with `getimagesize()`, and width/height attributes are added when it exceeds the avatar module's maximum.

## Settings
| Setting | Description | Default |
|---|---|---|
| mindks | How many DKs do founders need (unused, copy-paste leftover) | 8 |

## Player preferences
None.

## Hooks
- `header-pvp`: shows the avatar.

## Database & files
None. With `restrictsize` on, the server fetches the remote avatar URL with `getimagesize()` on every fight page.

## Notes
- The avatar URL is inserted into the `src` attribute unescaped. It relies on the avatar module's staff validation.
- The remote `getimagesize()` call can slow PvP pages when an avatar host is slow.
