# Mundane Module Manager Links

`classic-lotgd/mngmods.php` · **Category:** Administrative · **Version:** 1.0 · **Author:** RPGee.com
**Requires:** None
**Source:** mngmods.zip from dragonprime-reborn.ca

## Summary
A tiny admin convenience module: adds a "Manage Modules" shortcut to the village, forest and shades for superusers who can manage modules.

## Resurrection compatibility
**Not planned for conversion.** The core's staff links already do the same.

## What it does
For users with the `SU_MANAGE_MODULES` flag, adds "Manage Modules" (hotkey 1) under a "Superuser" nav heading in the village, the forest and the shades, linking to `modules.php`.

## Settings
None.

## Player preferences
None.

## Hooks
- `village`, `forest`, `shades` – add the link for module managers.

## Database & files
None.

## Notes
- The "Superuser" heading is added for every player, but the core hides empty headings, so ordinary players see nothing.
