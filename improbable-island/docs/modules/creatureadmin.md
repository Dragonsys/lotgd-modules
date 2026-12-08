# Improbable Creature Admin Spreadsheet Thing

`improbable-island/modules/creatureadmin.php` · **Category:** Administrative · **Version:** 2009-08-17 · **Author:** Dan Hall
**Requires:** creatureaddon and creaturetargets (Improbable Island modules, as owners of the objprefs it writes)
**Source:** lotgd-archivist/Improbable-Island

## Summary
An internal staff tool that updates a creature from one pasted row of the Island team's creature spreadsheet. Only useful if you use the same spreadsheet layout and the creaturetargets/creatureaddon modules.

## What it does
- **Superuser grotto**: "Spreadsheet Creature Admin" link, shown only to players whose `access` pref is set.
- The page shows a textarea. The admin pastes one tab-separated row: creature id, name, level, weapon, win message, lose message, description, then six groups of nine target fields (name, hp, attack/defence/msg when hit, attack/defence/hp/msg when destroyed).
- On submit it updates the `creatures` row (name, weapon, win, lose, level), stores the description as a `creatureaddon` objpref, turns on `usetargets` and writes the six target sets as `creaturetargets` objprefs.
- There is no preview; `op=finalize` is an empty placeholder.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| access | Player has access to the Creature Admin tool | 0 |

## Hooks
- `superuser`: grotto link for players with `access`.

## Database & files
Updates `creatures`; writes `module_objprefs` for objtype `creatures` under modules `creatureaddon` and `creaturetargets`.

## Notes
- **Security:** the pasted POST text goes into the UPDATE unescaped, and `creatureid` is unquoted, so the form is SQL-injectable (on PHP 5.4+ without magic quotes any apostrophe in a creature message also breaks the query). The page itself does not re-check `access` or superuser flags; it relies on the grotto link being the only way in. Only staff with the pref should be trusted with it.
- `debug()` prints the raw post and the split array.
- The submit `<input>` tag is not closed (missing `>`).
- `creatureadmin_run()` returns an undefined `$args`.
