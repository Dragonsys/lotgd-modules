# City Themed Creatures Editor

`classic-lotgd/citythemedcreatures_editor.php` · **Category:** Administrative · **Version:** 0.0.4 · **Author:** MarcTheSlayer (and Dragonprime Development Team) for RaynDarren
**Requires:** citythemedcreatures 20070202
**Source:** Cities__citythemedcreatures_editor_v0.0.4.zip from dragonprime-reborn.ca

## Summary
A replacement creature editor for the superuser grotto that understands City Themed Creatures: it lists creatures by level and by city location, and edits creature fields and all modules' creature prefs on one form.

## Resurrection compatibility
**Not planned for conversion.** The editor is only useful together with Cities (`cities`), which is not planned because the Villages module replaces it.

## What it does
- Users with SU_EDIT_CREATURES get "Themed Creatures Editor" under Editors. If `block` is on, the core creature editor link is hidden.
- **List**: navs for each level with creature counts; under the selected level, a sub-nav per city plus "No Location Set". The table shows id, name, level, location ("All" for anywhere-creatures), forest/graveyard flags, with Edit and Del links. A search box searches names, weapons, messages and creator.
- **Add/Edit**: name, weapon, win and death messages, level (1–18), forest/graveyard, AI script, plus the `prefs-creatures` settings of every module that has them. On save, health/attack/defence/exp/gold are set automatically from core `creature_stats()` for the chosen level, and changed module prefs are written and listed.
- **Delete** removes the creature row.

## Settings
| Setting | Description | Default |
|---|---|---|
| block | Block the core creature editor grotto link | (off) |

## Player preferences
None.

## Hooks
- `superuser`: editor link (and optional block of `creatures.php`).

## Database & files
Reads/writes `creatures`; module objprefs of type `creatures`. Needs `lib/creatures.php` with `creature_stats()` (DragonPrime Edition 1.1.x).

## Notes
- `run()` does not call `check_su_access()`; it relies on the grotto link and forced navigation.
- Posted creature fields and the search term go into SQL unescaped (admin-only SQL injection; apostrophes in creature text break saving). The posted `oldvalues` field is unserialized.
- Stats are only precomputed for levels 1–17 (`for ($i=1; $i<18; ...)`), so saving a level-18 creature runs on undefined stats and leaves its combat values unset.
- Deleting a creature does not delete its module objprefs.
- Uses `each()` (removed in PHP 8).
