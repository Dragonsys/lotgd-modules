# Online Chat Icon

`classic-lotgd/onlinechaticon.php` · **Category:** Commentary · **Version:** 0.0.3 · **Author:** MarcTheSlayer, idea (and images) from CavemanJoe
**Requires:** None
**Source:** onlinechaticon_v0.0.3.zip from dragonprime-reborn.ca

## Summary
Puts a small status icon in front of every commentary line showing whether the poster is offline, online elsewhere, or online in the same chat area. Purely cosmetic.

## Resurrection compatibility
**Not planned for conversion.** I'm leaving these status icons out of Resurrection Enhanced.

## What it does
- When a player views a commentary area, the module remembers that section as the player's "last section".
- Each displayed comment line gets a 3x16 icon:
  - `nearby.png` - the poster is you, or is logged in and was last in the same section.
  - `online.png` - the poster is logged in but last viewed a different section.
  - `offline.png` - the poster is not logged in (or has never been seen by this module).
  - `nonplayer.png` - lines with no bio link (e.g. `/game` system messages), to keep alignment.
- The poster is identified by parsing the `char=...&ret` part of the bio link in the rendered comment (works whether the link uses acctid or login).

Install: copy the four images from `modules/onlinechaticon/images/icons/onlinestatus/` to `images/icons/onlinestatus/` in the game root (the module settings page shows this as a note).

## Settings
None (only an install note).

## Player preferences
| Preference | Description | Default |
|---|---|---|
| section | Commentary section last in | (empty) |

## Hooks
- `blockcommentarea`: stores the current commentary section in the player's `section` pref.
- `viewcommentary` (priority 90): prefixes each comment line with the status icon.

## Database & files
No tables. One `accounts` + `module_userprefs` query per distinct poster per page (cached in a global array). Bundled images in `modules/onlinechaticon/images/icons/onlinestatus/`.

## Notes
- The lookup uses `LEFT JOIN ... WHERE modulename='onlinechaticon'`, which acts as an inner join: players who have never viewed commentary since the module was installed have no `section` pref and always show as offline.
- The value taken from the comment HTML is put into SQL quoted but not escaped; it comes from core-generated bio links, and the regex is greedy (`char=(.*)&ret`), so it relies on the comment body not containing another `&ret`.
