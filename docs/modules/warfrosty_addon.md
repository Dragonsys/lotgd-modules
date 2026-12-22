# Frosty the Snowman - Addon

`classic-lotgd/warfrosty_addon.php` · **Category:** Clanwar · **Version:** 1.1 · **Author:** CortalUX
**Requires:** clanwar 1.9, frosty 1.0
**Source:** Clans__clanwarpack.zip from dragonprime-reborn.ca

## Summary
A clanwar add-on for the Frosty the Snowman village event. During a clan war, helping the girl rebuild her snowman earns "Christmas Spirit Points" for the player's clan side, while ignoring her or leaving costs points.

## Resurrection compatibility
**Not planned for conversion.** It belongs to the Frosty the Snowman holiday event, and I'm not offering holiday modules on Resurrection Enhanced.

## What it does
Only while a clan war is running (clanwar `warstat` = 2) and the player is in the frosty event:
- On the event's first screen (if not yet seen today), a line says someone from another side walked past.
- **Help** (frosty `op=help`): +1 alignment (if active) and the clan side gains `rebuild` points.
- **Leave** or **Ignore**: -1 alignment (if active) and the side loses `ignore` points.

## Settings
| Setting | Description | Default |
|---|---|---|
| rebuild | Points for rebuilding the snowman | 0 |
| ignore | Points lost for ignoring the girl | 0 |

## Player preferences
None. Per clan (`prefs-clans`): `rebuild`, points earned (0).

## Hooks
- `clanwar-points`: adds this module's points to "Christmas Spirit Points".
- `footer-village`: reacts to the frosty event's choices.

## Database & files
None. Includes `modules/clanwar.php` at file level.

## Notes
- The alignment change includes `modules/alignment.php` and calls `align()`, but `align()` lives in `modules/alignment/func.php`; unless that file was already loaded on the page, this is a fatal error when alignment is active.
- The install message checks `warbloodbank_addon` instead of this module, and install writes a debuglog line.
- Both point settings default to 0.
