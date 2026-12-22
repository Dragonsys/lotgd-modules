# Circulum Pref Reset

`classic-lotgd/circulum_prefreset.php` · **Category:** Circulum Vitae · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** circulum 1.0
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
Lets the admin choose which other modules' player preferences are wiped when a player does a Circulum Vitae reset, and optionally clears the player's inventory.

## Resurrection compatibility
**Not planned for conversion.** The preference reset is an add-on of Circulum Vitae, and I'm not converting that rebirth system or anything built on it.

## What it does
- On a Circulum reset, the module names listed in the `reset` setting are added to the list of modules whose prefs the circulum core deletes for that player.
- If `inventoryreset` is on, all of the player's rows in the `inventory` table are deleted.
- If the `prizemount` module is active, the player's stored `prizemount` `oldmount` pref is deleted.
- Nothing is visible to players.

## Settings
| Setting | Description | Default |
|---|---|---|
| reset | Comma-separated module file names whose prefs are deleted on a CV (e.g. `lover,ella,dag`) | (empty) |
| inventoryreset | Reset the inventory (if installed) of a user who does a CV | Yes |

## Player preferences
None.

## Hooks
- `circulum-moduleprefs` – adds module names to the delete list, clears inventory and the prizemount pref.

## Database & files
Deletes from `inventory` (the inventory module's table) and `module_userprefs`.

## Notes
- If `reset` is empty the hook exits early, so the inventory and prizemount cleanup only run when at least one module name is configured.
- The inventory query assumes the `inventory` table exists; with `inventoryreset` on and no inventory module installed, the query fails.
