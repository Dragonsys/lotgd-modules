# Dunk Em

`classic-lotgd/dunkem.php` · **Category:** Amusement Park · **Version:** 1.22 · **Author:** Kalazaar, tweaks by DaveS
**Requires:** amusementpark (Amusement Park by Kalazaar), parkprizes (Park Prizes by Kalazaar)
**Source:** amusementpark0.zip from dragonprime-reborn.ca

## Summary
A dunk-tank game on the Amusement Park Midway, plus a random park event that can hand out a free throw.

## Resurrection compatibility
**Not planned for conversion.** I decided not to convert this one.

## What it does
- **Dunk <tank>** nav on park street 1 (Midway). A throw costs `gold` (default 1000). Rolls 1–10:
  - 1: total miss, lose `hp` × current hitpoints (default 14%) and 2 charm (can go negative).
  - 5: near miss, +2 charm.
  - 10: hit; then 1–3: water (gain `hp` × hitpoints), acid (gain hitpoints and `charm`), or empty pool (gain `charm`).
  - anything else: miss.
- **Park event** (chance 100, once per player per day; ticketless players are pointed to the ticket booth). Rolls 1–3: a free throw ticket, a near-collision (+`hp` × hitpoints) or being knocked down (-`hp` × hitpoints).
- The free throw uses the same odds but uses the `charm` setting for the miss penalty and near miss.
- `newday` resets counters.

## Settings
| Setting | Description | Default |
|---|---|---|
| name | Name of the stall | Dunk Em |
| owner | Who runs the stall | ShadowRaven |
| tank | Who is in the tank | Douglas |
| hp | Hitpoint multiplier lost/gained (0.02–0.48) | 0.14 |
| charm | Charm gained/lost | 2 |
| gold | Cost in gold | 1000 |
| maxvisit | Maximum throws per day | 3 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| visit | Throws today | 0 |
| rand | Had the random event today | 0 |

## Hooks
- `amusementpark-street1` – Dunk nav.
- `newday` – resets prefs and re-enables the event.
- Event hook `amusementpark` – chance 100.

## Database & files
None.

## Notes
- `maxvisit` only hides the "Throw Again" link; the `dunk` step does not check it, so a player can keep throwing by going back through the Midway nav.
- The event disables itself server-wide with `module_addeventhook("amusementpark","return 0;")` until a player who saw it gets a new day.
