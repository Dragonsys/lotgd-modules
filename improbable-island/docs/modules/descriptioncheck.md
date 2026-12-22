# Creature Description Tester

`improbable-island/modules/descriptioncheck.php` · **Category:** Administrative · **Version:** 2009-11-11 · **Author:** Dan Hall
**Requires:** None (reads descriptions stored by the Improbable Island `creatureaddon` module, not in this repo)
**Source:** lotgd-archivist/Improbable-Island

## Summary
A read-only staff page that lists every creature with its weapon, level, forest/graveyard flags and description, colour codes rendered. Useful for proofreading creature text; harmless.

## What it does
- **Superuser grotto**: "Creature Descriptions Checker" link for players whose `access` pref is set.
- The page lists all rows of `creatures` ordered by level and name: name, weapon, level, Jungle (`forest`) and FailBoat (`graveyard`) flags, and the description from the `creatureaddon` objpref ("No Description!" if empty).
- The intro text warns the page is resource-heavy (one objpref lookup per creature).

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| access | Player has access to the Creature Description Checker | 0 |

## Hooks
- `superuser`: grotto link for players with `access`.

## Database & files
Reads `creatures` and `module_objprefs` (objtype `creatures`, module `creatureaddon`, key `description`).

## Notes
- The page never looks at `access` itself; only the grotto link is hidden from other players. Since it only reads, anyone who types the URL can see nothing more than creature text.
- Despite the intro, win/lose messages are not shown.
- Runs on stock core; without `creatureaddon` every creature shows "No Description!".
