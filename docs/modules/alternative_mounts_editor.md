# Alternative Mounts Editor

`classic-lotgd/alternative_mounts_editor.php` · **Category:** Administrative · **Version:** 0.0.1 · **Author:** MarcTheSlayer and Dragonprime Development Team
**Requires:** None
**Source:** alternative_mounts_editor_v0.0.1.zip from dragonprime-reborn.ca

## Summary
A replacement for the core mount editor (mounts.php) with category browsing, sorting, search, an owners list, and editing of other modules' per-mount settings (`prefs-mounts`) on the same form. Admin-only tool; no player-facing effect.

## What it does
- Adds **Editors > Alt Mounts Editor** to the superuser grotto for users with `SU_EDIT_MOUNTS`. If `block` is on, the core mounts.php link is hidden.
- **Main page**: search box (matches name or description), category navs ("View by …", "View All"), and a table per category with Edit / Give / Deactivate (or Del / Activate for inactive mounts), gem and gold cost, location, forest fights, owner count, plus columns for six known mount-related modules if present (cities extra travel, alignment, darkhorse tavern finding, extra traveller, mount rarity, activity). Columns are sortable by name, gems, gold and location.
- **Add/Edit**: one form with the mount's core fields, every mount buff field (with the usual dynamic buff help text), and a section for each installed module that defines `prefs-mounts`. On save only changed module values are written back.
- **Give**: sets the editing admin's own mount to that mount and applies its buff (for testing).
- **Owners**: lists players who own the mount; with `SU_EDIT_USERS` names link to the user editor. A "Return to Mount Editor" nav then appears in the footer while the admin is in other pages.
- **Del** (only offered for inactive mounts): every owner loses the mount and gets the mount's current gem cost back as gems and gold cost into the bank; the mount and its objprefs are deleted.

## Settings
| Setting | Description | Default |
|---|---|---|
| defcat | Default mount category | Horses |
| block | Block mounts editor grotto link? | No |
| lastcat | Last mount category looked at (view only) | (empty) |

## Player preferences
None.

## Hooks
- `superuser`: adds the editor nav, optionally blocks mounts.php.
- `footer-user`: "Return to Mount Editor" nav after jumping to the user editor from the owners list.

## Database & files
Reads and writes the core `mounts`, `accounts` (refunds on delete, owner counts) and `module_objprefs` tables, and reads `modules` to find modules with `prefs-mounts`. Includes those module files to read their getmoduleinfo. No tables of its own.

## Notes
- `alternative_mounts_editor_run()` has no superuser check of its own; it relies on the grotto nav being the only way in.
- The search term (POST `q`) is put into SQL unescaped (`LIKE '%$q%'`) and echoed back into the input unescaped; admin-only, but injectable on modern PHP.
- The hidden `oldvalues` form field is `unserialize()`d from POST (object injection risk, admin-only).
- Uses `each()`, removed in PHP 8.
- Success messages on save say "Creature's main details" (copied from the creature editor).
