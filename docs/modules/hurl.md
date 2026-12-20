# Hurl Player

`classic-lotgd/hurl.php` · **Category:** Travel · **Version:** 1.0 · **Author:** Chris Vorndran
**Requires:** cities 1.0
**Source:** hurl.zip from dragonprime-reborn.ca

## Summary
A last-resort travel option: a catapult that throws a stranded player to another village once a day when they have no travels and no forest fights left.

## What it does
- Depending on `hook`, a "Catapult" nav appears either in the village gate section (on each page load with `chance`% probability) or in the travel screen ("Hitch a Ride").
- The catapult only works if the player has no free travels left (or has used the hitch module's ride today), has no forest fights left and has not been hurled today. Players with a mount are refused unless `mount` is on.
- The player picks any valid village (other than the current one) and is moved there instantly. Resets each new day.

## Settings
| Setting | Description | Default |
|---|---|---|
| hook | Where it appears: Village or Travel Area | Village |
| chance | Chance the catapult appears in the village (0–100) | 15 |
| mount | Players with a mount can use it | 0 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| hurled | Hurled today | 0 |

## Hooks
- `village` – random catapult nav.
- `travel` – catapult nav in the travel area.
- `newday` – resets `hurled`.

## Database & files
Reads the `mounts` table for the mount name.

## Notes
- Uses the `count-travels` and `validlocation` hooks of the cities module and the `hitch` module's `ridetoday` pref if present.
