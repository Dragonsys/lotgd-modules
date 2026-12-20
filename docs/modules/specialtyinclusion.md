# Specialtyinclusion for v1.11

`classic-lotgd/specialtyinclusion.php` · **Category:** Administrative · **Version:** 1.0 · **Author:** Christian Rutsch
**Requires:** None
**Source:** Specialties__specialtyinclusion0.zip from dragonprime-reborn.ca

## Summary
An admin helper that adds every installed specialty's skill points and uses to the main user editor, so staff can view and change them without opening each module's prefs page.

## Resurrection compatibility
**Not planned for conversion.** A small staff helper for the user editor.

## What it does
- In the superuser user editor (`modifyuserview`), adds a "Specialty points" section. For each specialty reported by the `specialtymodules` hook it shows two integer fields: "Skill points in <name>" and "Uses in <name>", filled from that module's `skill` and `uses` prefs for the edited account.
- When the editor form is submitted, any POST field named `specialty-<module>-<pref>` whose value differs from the stored pref is written with `set_module_pref(<pref>, value, <module>, acctid)`.
- Only specialties that answer the `specialtymodules` hook appear (modules that misspell that hook, such as specialtyarcanistskills, are missing).

## Settings
None.

## Player preferences
None.

## Hooks
- `modifyuserview` – saves posted specialty prefs and adds the editor fields.

## Database & files
No tables. Reads and writes other modules' `skill`/`uses` prefs.

## Notes
- The save code accepts any `specialty-<module>-<pref>` POST key, so it can write any pref of any module, not only skill/uses. It is reachable only from the user editor (requires user-edit superuser rights), so this is an admin-only capability rather than a player exploit.
- Values are not cast to integers before saving.
