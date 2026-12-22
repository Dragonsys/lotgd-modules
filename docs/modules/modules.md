# Show Modules link on Home page

`classic-lotgd/modules.php` · **Category:** General · **Version:** 1.0.1 · **Author:** Kickme
**Requires:** None
**Source:** Module Packs__modules_all.zip from dragonprime-reborn.ca

## Summary
Adds a "Module Info" link to the login page that lists the server's installed modules.

## Resurrection compatibility
**Not planned for conversion.** It only adds a link to the core's own module list page, `about.php?op=listmodules`.

## What it does
On the home (login) page, adds "Module Info" under "Other Info", linking to the core page `about.php?op=listmodules`.

## Settings
None.

## Player preferences
None.

## Hooks
- `index` – adds the link.

## Database & files
None.

## Notes
- The module's file name `modules.php` is the same as the core admin page `modules.php` (in the game root, not in `modules/`), which can be confusing but does not clash.
- Publicly listing installed modules and versions makes it easier for outsiders to look for known module bugs.
