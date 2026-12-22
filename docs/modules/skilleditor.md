# Skill Editor

`classic-lotgd/skilleditor.php` · **Category:** Specialties · **Version:** 1.1 · **Author:** Thanatos, based on Eth's mysticalshop
**Requires:** mana 1.0 (by Thanatos)
**Source:** mana.zip from dragonprime-reborn.ca

## Summary
A superuser editor for the `skills` table used by the mana skill system: list, add, edit and delete skills (name, specialty type, level requirement, mana cost and the buff fields the skill applies).

## Resurrection compatibility
**Not planned for conversion.** An editor for the skills table of `mana`, which is itself a shell.

## What it does
- Superusers with Edit Users get **Editors > Skill Editor** in the grotto.
- **Examine Skills** lists all skills ordered by type, level requirement and mana cost, with Edit and Delete (JavaScript confirm) links.
- **Add a Skill** / **Edit** show a form with: name, level requirement, specialty type, the buff messages (startmsg, effectmsg, roundmsg, effectnodmgmsg, effectfailmsg, wearoff), minion count, min/max goodguy and badguy damage, mana cost, rounds, badguy damage/attack/defense modifiers, attack/defense modifiers, lifetap, damage shield and regen. Saving inserts or updates the row.

## Settings
None.

## Player preferences
None.

## Hooks
- `superuser`: editor link for SU_EDIT_USERS.

## Database & files
Reads and writes the `skills` table (created by the mana module). Page parts in `modules/skilleditor/` (`view.php`, `add.php`, `edit.php`, `save.php`, `delete.php`), loaded by `require_once("modules/skilleditor/$what.php")`.

## Notes
- `skilleditor_install()` does not `return true`, so core may report the install as failed.
- The run function does not check superuser flags again, and the included file name comes from `httpget('what')`. Both are safe only because the game lets players follow just the links it offered, and those are the editor's own.
- Save puts POSTed text into double-quoted SQL after `stripslashes` and numeric fields unquoted, so a `"` in any message breaks the query (admin-only SQL injection).
- Blank modifier fields are saved as 0 rather than 1, which turns e.g. an empty `atkmod` into a zero attack multiplier.
- The `name` field uses an invalid showform type (`Name`), and the cache keys it invalidates (`modules-skilleditor-*`) are leftovers from mysticalshop.
