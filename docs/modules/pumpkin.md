# Pumpkin Carving Contest

`classic-lotgd/pumpkin.php` · **Category:** Village · **Version:** 1.0 · **Author:** Red Yates
**Requires:** None

## Summary
A Halloween village attraction: pay gold to carve a pumpkin and maybe win gold back. The best carvers get their name displayed in the village.

## Resurrection compatibility
**Incompatible with Resurrection Enhanced**, so it is not planned for conversion. Its `pumpkinloc` setting uses the `location` type, which Resurrection Enhanced's settings check does not accept, so its settings page would always answer "Invalid or stale settings.". The same contest in the Haunted House, `pumpkinhouse`, has the same problem.

## What it does
Adds "Pumpkin Patch" to the market section of the village nav in the configured village (none until `pumpkinloc` is set). The player may carve `perday` times per day (default 1) for `cost` gold (default 25). Result roll 1–30:

| Roll | Result |
|---|---|
| 30 (1 in 30) | First Prize: 5× cost, "First Prize" buff (10 rounds, attack/defence ×1.02), and the player becomes the displayed winner |
| 21–29 | 3× cost |
| 11–20 | Cost refunded |
| 1–10 | Nothing |

The village description shows "A very intricately carved pumpkin..." with the current winner's name. Tries reset on new day.

## Settings
| Setting | Description | Default |
|---|---|---|
| perday | Tries at carving per day | 1 |
| cost | How much to carve a pumpkin | 25 |
| pumpkinloc | Village the pumpkin carving is in | (blank) |
| winner | Account id whose pumpkin is on display | 0 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| tries | Times carved today | 0 |

## Hooks
- `village` — adds the nav.
- `village-desc` — shows the winner's pumpkin.
- `newday` — resets `tries`.
- `changesetting` — follows a village rename.

## Database & files
None.

## Notes
- The winner's name is read with `db_query_cached(..., "pumpkinwinner")` and the cache is never invalidated, so a new winner may not show until the cache expires.
- Expected return is about 1.4× the stake per try with defaults (the header comment's odds differ from the code).
