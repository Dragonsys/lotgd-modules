# Dragon Ride

`classic-lotgd/dragonride.php` · **Category:** Amusement Park · **Version:** 1.13 · **Author:** Kalazaar, tweaks by DaveS
**Requires:** amusementpark (Amusement Park by Kalazaar), parkprizes (Park Prizes by Kalazaar)
**Source:** amusementpark0.zip from dragonprime-reborn.ca

## Summary
A paid dragon ride on the Amusement Park's "Rides N Stuff" street, plus a random park event. Rides randomly give or take hitpoints, forest fights, gold and charm.

## Resurrection compatibility
**Not planned for conversion.** I decided not to convert this one.

## What it does
- **Dragon Ride** nav on park street 2. A ride costs `gold` (default 1000) and is limited to `maxvisit` (default 3) per day. Each ride rolls 1–3:
  1. Air sickness: lose `hp` × current hitpoints (default 14%), 20% of forest fights and 20% of the remaining gold.
  2. Great ride: +5 forest fights and +2 charm (hardcoded, not the `charm` setting).
  3. Nearly eaten: lose `hp` × hitpoints and 2 charm.
- **Park event** (chance 100, once per player per day): if the player has not bought a park ticket they are pointed to the ticket booth. Otherwise one of: a stranger hands over a free ride ticket, a falling rider is dodged (+15% hitpoints) or lands on the player (-15% hitpoints).
- The free ride uses the same three outcomes; outcomes 2 and 3 use the `charm` setting.
- `newday` resets the visit counter and the event flag.

## Settings
| Setting | Description | Default |
|---|---|---|
| name | Name of the stall | Dragon Rides |
| owner | Who runs the ride | Cryshalsing |
| dname | Name of the dragon | Chromos |
| hp | Hitpoint multiplier lost/gained (0.02–0.48) | 0.14 |
| charm | Charm gained/lost by this event | 2 |
| gold | Cost in gold | 1000 |
| maxvisit | Maximum rides per day | 3 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| visit | Times ridden today | 0 |
| rand | Has the player had the random event today? | 0 |

## Hooks
- `amusementpark-street2` – Dragon Ride nav.
- `newday` – resets prefs and re-enables the event hook.
- Event hook `amusementpark` – chance 100.

## Database & files
None.

## Notes
- After the event fires, the module calls `module_addeventhook("amusementpark","return 0;")`, which changes the event chance for the whole server, not just this player. The event stays off for everyone until a player who saw it gets a new day.
- The falling-rider event can reduce hitpoints to 0 or below without killing the player.
- Ride outcome 3 on the free ride prints both "lose 2 charm" and "lose N charm" but only subtracts `charm`.
