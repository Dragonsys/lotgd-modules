# Improbable Housing: Teleportation Beacons

`improbable-island/modules/improbablehousing_teleportbeacon.php` · **Category:** Housing · **Version:** 2010-11-30 · **Author:** Dan Hall, aka Caveman Joe, improbableisland.com
**Requires:** None declared (needs improbablehousing and oneshotteleporter)
**Source:** lotgd-archivist/Improbable-Island

## Summary
Lets a dwelling owner crowd-fund a Teleportation Beacon; while it has fuel, players using a One-Shot Teleporter can jump straight to that dwelling's entrance. Anyone can donate cigarettes (gems) towards the beacon and its daily fuel. Needs improbablehousing and the oneshotteleporter module.

## What it does
- In a dwelling's entrance room (room 0), the owner/master-key holder sees **About Teleportation Beacons** and can **start a fund** for `startupcost` gems (default 50).
- While the fund is open, any visitor sees **Donate cigarettes towards buying a Teleportation Beacon** and types an amount (must be numeric, positive and not more than they have). When the total is reached the beacon is built with 1 day of fuel.
- Once built, any visitor sees **Buy fuel** and can pay `costperday` gems (default 4) for one more game day of fuel.
- Every game day (`newday-runonce`) each beacon's fuel drops by 1.
- When a player uses a One-Shot Teleporter (`teleport` hook), every dwelling with fuel above 0 is listed under "Dwellings", linking to its entrance.

## Settings
| Setting | Description | Default |
|---|---|---|
| costperday | Cost in cigarettes to fuel a beacon for one game day | 4 |
| startupcost | Cost in cigarettes to buy a beacon | 50 |

## Player preferences
None.

## Hooks
- `improbablehousing_interior` – beacon navs in room 0.
- `teleport` – lists fuelled dwellings as teleport destinations (raised by oneshotteleporter).
- `newday-runonce` – decrements all beacon fuel.

## Database & files
Stores `beacon_cigsleft` and `beacon_fuel` in improbablehousing's `building_prefs` table.

## Notes
- Needs improbablehousing (tables and `get/set/clear_building_pref`) and oneshotteleporter.
- **Donation amount:** the POSTed amount is checked with `is_numeric`, so fractions such as `0.4` are accepted. The fraction is subtracted from the player's gems in the session and from the fund total; since `gems` is an integer column, the saved gem count may be rounded back up, letting a player chip away at the fund for free.
- Teleport links go to `op=interior` for room 0, which checks only the room lock, not the dwelling's front-door lock, so a locked dwelling with a fuelled beacon can still be entered by teleport.
- Fuel keeps going negative every day; it is only reset to 0 when someone opens a beacon page.
- The teleport hook runs one query per fuelled dwelling to fetch its name (no caching).
