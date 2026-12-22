# Pumpkin Carving - Haunted Castle

`classic-lotgd/pumpkinhouse.php` · **Category:** Haunted House · **Version:** 1.0 · **Author:** Red Yates, edits by KainStrider for Haunted House
**Requires:** None declared (reached from the hauntedhouse module)
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
A Halloween pumpkin-carving contest in the Haunted House garden. Pay a little gold to carve, with a chance to win gold back and a 1-in-30 chance to have your pumpkin displayed in the village.

## Resurrection compatibility
**Incompatible with Resurrection Enhanced**, so it is not planned for conversion. Its `pumpkinloc` setting is declared with the `location` type (`"Village the pumpkin carving is in, location|"`). The game's settings form can draw that type, but its settings check (`SettingDescriptor::declare()` in `src/Http/SettingDescriptor.php`) rejects it, so the module's settings page answers "Invalid or stale settings." and `cost`, `perday` and the village could never be saved. The game will not be changed for this. An earlier conversion was removed.

## What it does
- Entered at `runmodule.php?module=pumpkinhouse`. The only exit nav is "Return to the Haunted Gardens" (`hauntedhouse` module), and this module adds no entry nav of its own.
- **Carve a Pumpkin** costs `cost` gold (default 25), `perday` times per day (default 1). The roll is 1–30:
  - 30 (1/30): First Prize. 5× the cost back, a 10-round +2% attack/defense buff, and the player's name shown on a pumpkin pedestal in the `pumpkinloc` village description.
  - 21–29 (9/30): 3× the cost back.
  - 11–20 (10/30): the cost back.
  - 1–10 (10/30): nothing.
- On average a carve returns about 1.4× its cost, so it is a small profit.
- Every carve is announced in the news.

## Settings
| Setting | Description | Default |
|---|---|---|
| perday | Tries at carving per day | 1 |
| cost | How much to carve a pumpkin | 25 |
| pumpkinloc | Village the pumpkin display is in | (empty) |
| winner | Whose pumpkin is on display (acctid) | 0 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| tries | Times carved today | 0 |

## Hooks
- `newday`: resets `tries`.
- `changesetting`: follows a renamed village for `pumpkinloc`.
- `village-desc`: shows the winner's pumpkin in `pumpkinloc`.
- `village`: registered, but there is no handler for it.

## Database & files
Reads `accounts` for the winner's name.

## Notes
- The winner name is read with `db_query_cached(..., "pumpkinwinner")` and the cache is never invalidated, so a new winner's name may not show until the cache expires.
- `pumpkinloc` defaults to empty, so the pedestal never shows until it is set.
- Needs the hauntedhouse module (not part of this module) to be reachable.
