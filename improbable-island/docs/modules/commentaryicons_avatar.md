# Commentary Icons: Avatars

`improbable-island/modules/commentaryicons_avatar.php` · **Category:** Commentary Icons · **Version:** 2010-06-02 · **Author:** Dan Hall
**Requires:** None declared (uses the `avatar` module's prefs)
**Source:** lotgd-archivist/Improbable-Island

## Summary
Adds the poster's avatar picture to the mouseover of each comment, for players who have bought an avatar and had it validated through the `avatar` module.

## What it does
- When a player posts, if their `avatar` module prefs show `bought`, a non-empty `avatar` URL and `validated`, an `<img>` of that URL is added to the comment's mouseover info.
- No preferences to turn it off.

## Settings
None.

## Player preferences
None.

## Hooks
- `postcomment` (priority 25) – adds the avatar image.

## Database & files
None.

## Notes
- Needs Improbable Island's commentary rewrite (`postcomment` with `$args['info']['mouseover']`).
- Reads prefs from the `avatar` module (which exists in the main collection as `modules/avatar.php`), not from Improbable Island's own `hunterslodge_avatar`. `commentaryicons_physdesc` does the same job using `hunterslodge_avatar`, so on II this module looks superseded.
- The avatar URL is inserted unescaped; it relies on the admin validation step of the avatar module.
- Leaves a `debug("Avatar!")` call.
