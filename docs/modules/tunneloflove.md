# Tunnel of Love

`classic-lotgd/tunneloflove.php` · **Category:** Amusement Park · **Version:** 1.12 · **Author:** Kalazaar, Tweaks by DaveS
**Requires:** amusementpark (Amusement Park by Kalazaar), parkprizes (Park Prizes by Kalazaar)
**Source:** amusementpark0.zip from dragonprime-reborn.ca

## Summary
A flavour ride in the Amusement Park. Married players ride with their spouse; single players are paired with a random living player, and a news line reports them kissing. No stat effects.

## Resurrection compatibility
**Not planned for conversion.** I'm not converting this Amusement Park ride.

## What it does
- **Rides street** (`amusementpark-street2`): link under the ride's name (default "Tunnel of Love").
- **Get on the ride**: costs `gold` (default 1000), once per day.
  - Married to a player: a three-page romantic ride with the spouse.
  - Not married: the player shares a boat with a random other living player; at the end a news line says "<player> was seen kissing <random player> in a boat".
- **Park event** (weight 100): if the player has not entered the park, a ticket-booth notice and the owner's invitation; inside the park, "You have been selected to go on a Tunnel of Love Ride!" with a free ride (same random-partner ride and news line).
- New day resets the daily ride and the event flag.

## Settings
| Setting | Description | Default |
|---|---|---|
| name | Name of the stall | Tunnel of Love |
| owner | Who runs the ride (female) | `b`%Laurana`b |
| gold | Cost in gold | 1000 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| visit | Visited the tunnel today | 0 |
| rand | Has had the random event today | 0 |
| randname | Name of the random rider | (empty) |

## Hooks
- `amusementpark-street2` – ride link.
- `newday` – resets prefs and re-enables the event.
- Event hook `amusementpark` – free ride, chance 100.

## Database & files
No tables. Picks a random partner from `accounts` and reads the spouse's name.

## Notes
- When the event fires it calls `module_addeventhook("amusementpark","return 0;")`, which disables the event for every player, not just this one; it is only re-enabled when that same player has a new day.
- The news line names a random real player as kissing someone without their involvement; some communities may object.
- Players married to the NPC Seth/Violet get an empty partner name (no matching account).
- `$hploss` is computed but unused.
