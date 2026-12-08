# Mount Accessories - Stamina System Integration

`improbable-island/modules/backup/mountaccessoriesstamina.php` · **Category:** Mount Accessories · **Version:** 0.1 2009-01-13 · **Author:** Dan Hall, aka Caveman Joe, improbableisland.com
**Requires:** None declared (needs mountaccessories and staminasystem)
**Source:** lotgd-archivist/Improbable-Island

## Summary
An older (backup) add-on for mountaccessories meant to let a mount accessory also apply staminasystem buffs (cheaper or more rewarding actions). As written it does not work: it reads the wrong variable and listens on a misnamed hook. Needs mountaccessories (also a backup copy) and the Improbable Island staminasystem.

## What it does
Intended behaviour (from the file's header comment): in the mountaccessories editor, an admin adds keys like `numberofstaminabuffs=>2`, `staminabuffref1`, `staminabuffname1`, `staminabuffaction1`, `staminabuffcostmod1`, `staminabuffexpmod1`, `staminabuffrounds1`, `staminabuffroundmsg1`, `staminabuffwearoffmsg1` (and `staminabuffclass<n>`), and when the accessory is applied each listed stamina buff is applied; when accessories are stripped the buffs are removed.

## Settings
None.

## Player preferences
None.

## Hooks
- `mountaccessories_apply_accessory` – apply stamina buffs.
- `mountaccessories_strip_accessory` – strip stamina buffs.

## Database & files
None.

## Notes
- **Does not work as written:** the hook handler reads a global `$acc` instead of the hook's `$args`, so the accessory data is always empty and nothing useful is applied (an empty-named stamina buff may be created).
- The loop runs from 0 to `numberofstaminabuffs` inclusive, but the documented keys start at 1, so it would also process a non-existent buff 0.
- mountaccessories raises `mountaccessories_strip_accessories` (plural) and passes only the accessory key; this module listens for `mountaccessories_strip_accessory`, so the strip handler never runs.
- Like mountaccessories, it includes `modules/mountaccessories/lib.php`, which does not match its `modules/backup/` location.
