# Graveyard Haunting

`classic-lotgd/graveyard_haunt.php` · **Category:** Graveyard · **Version:** 1.0 · **Author:** Core extraction by Oliver Brendel
**Requires:** None declared (needs the Shinobi Legends `deathoverlord_actions` hook)
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
The core "Haunt a foe" graveyard favour pulled out into a module for Shinobi Legends' graveyard. It is unfinished: its hooks only run for account id 7 and the haunting itself is buggy.

## Resurrection compatibility
**Not planned for conversion.** The core already has Haunt a Foe.

## What it does
- Intended: in the Mausoleum, Ramius (the death overlord) offers "Haunt a foe" for `hauntcost` favour (default 25). The dead player searches by name (letters in order, max 100 results), picks a target, and a level roll (`e_rand(0, your level)` > `e_rand(0, their level)`) decides success. On success the target gets a news line and a system mail, and at their next new day loses `turnloss` forest fights (default 1).
- Actual: `dohook` returns immediately for everyone except account 7, so the menu option and the new-day penalty never appear for normal players.

## Settings
| Setting | Description | Default |
|---|---|---|
| hauntcost | Cost to haunt (favour) | 25 |
| turnloss | Turns lost by a successfully haunted user | 1 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| hauntedby | Account id of the haunter (view only) | (empty) |

## Hooks
- `deathoverlord_actions`: adds "Haunt a foe" to the overlord's favour list (not a core hook).
- `newday`: applies the turn loss and clears `hauntedby`.

## Database & files
None. Reads `accounts`.

## Notes
- Debug lock: `if ($session['user']['acctid']!=7) return $args;` disables both hooks for everyone else.
- On success it sets `hauntedby` on the **haunter**, not the target (no user id passed), so the wrong player loses turns.
- The "already haunted" check reads `$row['hauntedby']`, a column that is not selected; the correct value is fetched into `$already_haunted` but never used.
- The favour cost is subtracted using `get_module_pref('hauntcost')` (a pref that does not exist, so 0); any real cost must come from the overlord hook.
- The stage 3 `name` value goes into SQL unescaped; it comes from links the module built itself, so it relies on players using those links.
