# Lady or Gentleman

`classic-lotgd/ladyorgent.php` · **Category:** Village Specials · **Version:** 1.0 · **Author:** Qwyxzl
**Requires:** None (supports alignment)
**Source:** ladyorgent.zip.zip from dragonprime-reborn.ca

## Summary
A village event in which a passing lady (for male players) or gentleman (for female players) drops an earring or hat ornament. The player can return it or keep it; either way there is a chance of a gem, at most once per day.

## What it does
- Village event, weight 100. Flavor text always shows; the item only drops if the player has not received a gem today and the drop roll succeeds:
  - If `dkmax` is 0: `chance`% (default 50).
  - Otherwise: no drop below `dkmin` DKs (or at exactly `dkmin` below `levelmin`) or above `dkmax`. Between them the chance falls linearly from 100% at `dkmin` to 0% at `dkmax`.
- **Leave it**: nothing.
- **Pick it up**, then:
  - **Return it**: news line, `align`% chance of +1 alignment, `gemchance`% chance of a gem (default 100%).
  - **Keep it**: news line ("Finders keepers"), `align`% chance of -1 alignment, `gemchance`% chance the item contains a gem.
- Getting a gem sets `gotreward`, which blocks further drops until the next new day.

## Settings
| Setting | Description | Default |
|---|---|---|
| dkmin | DK at which drops start | 0 |
| levelmin | Level (at `dkmin` DKs) at which drops start (1–15) | 1 |
| dkmax | DK at which drops stop (0 = never) | 0 |
| chance | Drop chance if `dkmax` = 0 (5–100) | 50 |
| gemchance | Chance of a gem if the item drops (5–100) | 100 |
| align | Chance of an alignment change, if alignment is installed (5–100) | 50 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| gotreward | Has player received a gem today? | 0 |

## Hooks
- `newday` – clears `gotreward`.
- `changesetting` – registered but not handled.
- Event hook `village` – fixed chance 100.

## Database & files
None. Writes debuglog entries with the rolls.

## Notes
- With defaults, keeping the item is just as rewarding as returning it (gem chance is the same); only alignment differs.
- `dkmin` and `levelmin` are ignored when `dkmax` is 0.
- `does_item_drop()` is a global function name without a module prefix (possible clash with other modules).
