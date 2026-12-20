# Alternative Creatures Editor

`classic-lotgd/alternative_creatures_editor.php` · **Category:** Administrative · **Version:** 0.0.4 · **Author:** MarcTheSlayer and Dragonprime Development Team
**Requires:** None (needs a core with `lib/creatures.php` / `creature_stats()` and creature A.I. scripts)
**Source:** alternative_creatures_editor_v0.0.4.zip from dragonprime-reborn.ca

## Summary
A replacement creature editor for the grotto. It can add one creature to several levels at once, edit other modules' creature prefs on the same form, search creatures, and delete their object prefs along with them.

## What it does
- Users with Edit Creatures get "Alt Creature Editor" under Editors. If `block` is on, the core creature editor link is hidden.
- **List:** creatures for one level (level navs show counts), or search results across name, weapon, win/lose messages and author.
- **Add:** name, weapon, win and death messages, forest/graveyard flags, A.I. script, and level checkboxes (1–18). One creature row is inserted per ticked level, with health/attack/defense/exp/gold from `creature_stats(level)`. Every module's `prefs-creatures` fields appear on the form and are saved for each new creature.
- **Edit:** changes only fields that differ from the stored values (passed in a hidden serialized `oldvalues` field). Stats are recalculated for the chosen level. Changed module prefs are saved.
- **Delete:** removes the creature and its module object prefs (core `creatures.php` does not do the second part).

## Settings
| Setting | Description | Default |
|---|---|---|
| block | Hide the core creature editor grotto link | No |

## Player preferences
None.

## Hooks
- `superuser`: grotto link.

## Database & files
Reads and writes `creatures` and `module_objprefs`. Reads the `modules` table to find modules with creature prefs.

## Notes
- **PHP compatibility:** uses `mysql_real_escape_string()` (removed in PHP 7) and `each()` (removed in PHP 8). On modern PHP, saving fails.
- The A.I. script field is saved without escaping (on purpose, per the changelog). A quote in the script breaks the query and allows SQL injection by whoever edits creatures.
- `oldvalues` is a hidden POST field that is `unserialize()`d. Staff-only, but unserializing client data is unsafe.
- The search box puts the posted `q` into SQL unescaped and echoes it raw into the input's `value` attribute (staff-only).
- Loads `citythemedcreatures` object prefs into an array that is never used.
