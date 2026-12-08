# Commentary Icons: Armour

`improbable-island/modules/commentaryicons_armour.php` · **Category:** Commentary Icons · **Version:** 2010-06-02 · **Author:** Dan Hall
**Requires:** None
**Source:** lotgd-archivist/Improbable-Island

## Summary
Adds the poster's armour (as an icon if one exists, otherwise as text) to the mouseover info of each comment in Improbable Island's commentary system.

## What it does
- When a player posts, the armour name is turned into a file name (lowercased, spaces, punctuation and digits removed) and looked up as `images/icons/armour/<name>.png`. If found, the mouseover gets the image and the armour name; otherwise "Armour: <name>".
- Players can hide their own armour (`user_showmyarmour`) or stop seeing other people's (`user_showarmour`).

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| user_showmyarmour | Show an icon for my character's armour in commentary areas | 1 |
| user_showarmour | Show other people's armour in commentary areas | 1 |

## Hooks
- `postcomment` (priority 70) – stores the armour info with the new comment.
- `commentbuffer` – removes armour info from displayed comments if the viewer turned it off.

## Database & files
- Expects icons in `images/icons/armour/` (not in this repo).
- Data is stored by the II commentary system in the comment's `info` array.

## Notes
- Needs Improbable Island's commentary rewrite (`postcomment` with `$args['info']`, `commentbuffer`); stock 1.1.x has neither.
- The armour name is inserted into the mouseover HTML without escaping. On Improbable Island players can rename their armour (`hunterslodge_customarmour`, which runs the name through II's `comment_sanitize()`); whether HTML can get through depends on that function and on how the II commentary code renders mouseovers, neither of which is in this repo.
- The `$armour` variable is built and never used.
