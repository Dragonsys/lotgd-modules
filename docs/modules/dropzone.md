# DropZone

`classic-lotgd/dropzone.php` · **Category:** Amusement Park · **Version:** 1.12 · **Author:** Kalazaar, tweaks by DaveS
**Requires:** amusementpark (Amusement Park by Kalazaar), parkprizes (Park Prizes by Kalazaar)
**Source:** amusementpark0.zip from dragonprime-reborn.ca

## Summary
A paid drop-tower ride on the Amusement Park's "Rides N Stuff" street, plus a random park event involving falling cages.

## Resurrection compatibility
**Not planned for conversion.** I decided not to convert this one.

## What it does
- **Ye Olde DropZone** nav on park street 2. The player climbs the tower and rides for `gold` (default 1000), up to `maxvisit` (default 3) times a day. Each ride rolls 1–3:
  1. The rope snaps: lose `hp` × current hitpoints (default 14%).
  2. Exhilarated: 15-round buff, defence ×1.05.
  3. Feel ill: 15-round buff, defence ×0.95.
- **Park event** (chance 100, once per player per day; ticketless players are pointed to the ticket booth). Rolls 1–3: crushed by a cage (hitpoints set to 1), cage lands nearby (lose `hp` × hitpoints), or laughing at riders (spirits set to 2).
- `newday` resets the ride counter and event flag.

## Settings
| Setting | Description | Default |
|---|---|---|
| name | Name of the stall | Ye Olde DropZone |
| owner | Who runs the ride (female) | Canuck |
| hp | Hitpoint multiplier lost (0.02–0.48) | 0.14 |
| gold | Cost in gold | 1000 |
| maxvisit | Maximum rides per day | 3 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| visit | Times ridden today | 0 |
| rand | Had the random event today | 0 |

## Hooks
- `amusementpark-street2` – DropZone nav.
- `newday` – resets prefs and re-enables the event.
- Event hook `amusementpark` – chance 100.

## Database & files
None.

## Notes
- Like the other park rides, the event disables itself with `module_addeventhook("amusementpark","return 0;")`, which is server-wide, until a player who saw it gets a new day.
- `name` and `owner` are declared as `int` settings although they hold text.
