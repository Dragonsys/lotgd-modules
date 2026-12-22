# Broomstick Ride

`classic-lotgd/broomsticks.php` · **Category:** Amusement Park · **Version:** 1.12 · **Author:** Kalazaar, Tweaks by DaveS
**Requires:** amusementpark, parkprizes (Amusement Park Package; no versions given)
**Source:** amusementpark0.zip from dragonprime-reborn.ca

## Summary
A paid ride for the Amusement Park package, plus a random park event where a runaway broomstick flies past the player.

## Resurrection compatibility
**Not planned for conversion.** I'm not converting the broomstick ride.

## What it does
- **Ride:** listed on the park's "Rides N Stuff" street (`amusementpark-street2`) under the stall name. The owner (default Angela) charges `gold` gold (default 1000) per ride, up to `rides` rides per day (default 3). A 1–9 roll per ride:
  - 2/9: fall off, -2 charm.
  - 2/9: great ride, +3 forest fights.
  - 1/9: grab `mingem`–`maxgem` gems (default 1–2).
  - 2/9: broom vanishes, lose `hp` × current hitpoints (default 14%).
  - 2/9: "Broomsticks" buff, defence ×1.05 for 15 rounds.
- **Park event** (amusementpark event, weight 100): if the player has not entered the park today they see the ticket booth and are told to visit the ride. Otherwise a runaway broomstick: lose `hp` × hitpoints, turns cut to 1, lose `charm` charm, gain `charm` charm, or +1 forest fight (1 in 5 each).
- New day resets the ride count.

## Settings
| Setting | Description | Default |
|---|---|---|
| name | Name of the stall | The Broomstick Ride |
| owner | Who runs the ride (female) | Angela |
| rides | Rides allowed per player per day | 3 |
| hp | Hitpoint multiplier lost by this event (0.02–0.48) | .14 |
| charm | Charm gained/lost by the random event | 2 |
| gold | Cost in gold | 1000 |
| mingem | Minimum gems given | 1 |
| maxgem | Maximum gems given | 2 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| rides | Rides taken today | 0 |
| rand | Has the player had the random event today | 0 |

## Hooks
- `amusementpark-street2`: adds the ride to the street.
- `newday`: resets `rides`/`rand`, and re-enables the event (see Notes).
- Event hook `amusementpark` (chance 100).

## Database & files
None. Reads `parkgold`/`parkgem` settings of amusementpark and `entered`/`stamped` prefs of parkprizes/amusementpark.

## Notes
- To make the event once per day, the module calls `module_addeventhook("amusementpark","return 0;")` when it fires and resets it to 100 on that player's next new day. Event chances are global, so one player triggering the event turns it off for everyone until that player's new day.
- `$gems` is never set in the run function, so rides only ever cost gold.
- The ride count is incremented even when the player could not pay.
- The ride's charm loss is a fixed 2; the `charm` setting only affects the random event.
- `$op==httpget('op')` in the event is a comparison, not an assignment (harmless; `$op` is always empty).
