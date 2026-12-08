# Commentary Icons: Weapons

`improbable-island/modules/commentaryicons_weapon.php` · **Category:** Commentary Icons · **Version:** 2010-06-02 · **Author:** Dan Hall
**Requires:** None
**Source:** lotgd-archivist/Improbable-Island

## Summary
Adds the poster's weapon (as an icon if one exists, otherwise as text) to the mouseover info of each comment in Improbable Island's commentary system. Twin of `commentaryicons_armour`.

## What it does
- When a player posts, the weapon name is turned into a file name (lowercased, spaces, punctuation and digits removed) and looked up as `images/icons/weapons/<name>.png`. If found, the mouseover gets the image and weapon name; otherwise "Weapon: <name>".
- Players can hide their own weapon (`user_showmyweapon`) or stop seeing other people's (`user_showweapons`).

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| user_showmyweapon | Show an icon for my character's weapon in commentary areas | 1 |
| user_showweapons | Show other people's weapons in commentary areas | 1 |

## Hooks
- `postcomment` (priority 70) – stores the weapon info with the new comment.
- `commentbuffer` – removes weapon info from displayed comments if the viewer turned it off.

## Database & files
- Expects icons in `images/icons/weapons/` (not in this repo).

## Notes
- Needs Improbable Island's commentary rewrite (`postcomment` with `$args['info']`, `commentbuffer`); stock 1.1.x has neither.
- The weapon name goes into the mouseover HTML unescaped. Players can rename weapons on Improbable Island (`hunterslodge_customweapon`, filtered by II's `comment_sanitize()`); whether that allows HTML injection depends on code not in this repo.
- The `$weapon` variable is built and never used.
