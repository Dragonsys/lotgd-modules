# Extra Stats

`classic-lotgd/extrastats.php` · **Category:** User Interface · **Version:** 1.0 · **Author:** UnderDark
**Requires:** None
**Source:** extrastats.zip from dragonprime-reborn.ca

## Summary
Adds three numbers to the character stats panel: weapon damage, armour strength and drunkenness. Will not run on PHP 8 without small fixes.

## Resurrection compatibility
**Not planned for conversion.** A clean-room rewrite, [Stat Panel](statpanel.md) (`statpanel`), replaces it, together with the nine other stat display modules: a new module for Resurrection Enhanced, in [enhanced/statpanel/](../../enhanced/statpanel/README.md).

## What it does
- In the stats sidebar: "Weapon Damage" and "Armor Strength" under Equipment Info, "Drunkenness" under Vital Info.

## Settings
None.

## Player preferences
None.

## Hooks
- `charstats` – adds the three stat lines.

## Database & files
None.

## Notes
- Uses bare array keys (`$session[user][weapondmg]`), which are undefined constants: a warning on PHP 7, a fatal error on PHP 8. Should be `$session['user']['weapondmg']` etc.
- The file starts with tab characters and the short open tag `<?`. The tabs are sent as output before headers, and with `short_open_tag` off the module does not load at all.
