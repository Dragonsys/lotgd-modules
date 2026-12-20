# Dwellings Antiplunder

`classic-lotgd/dwellings_antiplunder.php` · **Category:** Dwellings · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** dwellings_plunder 1.02, dwellings 20060212
**Source:** Dwellings__dwellings0.zip from dragonprime-reborn.ca

## Summary
Lets a player log out as a night guard at a dwelling's coffers. Anyone who tries to plunder that dwelling has to fight the guard first. Guarding costs part of the next day's forest fights.

## What it does
- Inside any dwelling a "Coffers Safety" nav shows whether someone is guarding and, for players with at least 1 DK who are not already guarding somewhere, offers "Stand guard". The player does not need to own the dwelling.
- Standing guard logs the player out in that dwelling. The guard does not take a sleeping place (the sleeper limit is raised by one).
- When `dwellings_plunder` rolls its trap for a guarded dwelling, the plunderer is forced to fight the guard (using the guard's stats). A guard can handle `maxguards` (default 5) attacks before they stop counting.
- At the guard's next new day, if any attack happened, they lose `turns`% (default 40) of their forest fights and stop guarding. Logging in again also ends guard duty.
- Dwelling Management shows the current guard's name and weapon.

## Settings
| Setting | Description | Default |
|---|---|---|
| turns | Percentage of new-day turns a guard loses (1–100) | 40 |
| maxguards | Maximum fights a guard can handle (1–20) | 5 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| standsinwhatdwelling | Dwelling ID the player is guarding | – |
| guarded | Number of incidents during the guard | – |

## Hooks
- `dwellings_plunder_traps` (priority 50) – forces a fight against the guard.
- `newday` (priority 5) – turn penalty and end of guard duty.
- `dwellings-inside` (priority 5) – guard text and "Coffers Safety" nav.
- `dwellings-addsleepers` (priority 5) – extra sleeping place for the guard.
- `player-login` – clears guard duty.
- `dwellings-management` – shows the guard.

## Database & files
Looks up guards directly in `module_userprefs`.

## Notes
- The turn penalty is only applied if the guard was attacked; standing guard is otherwise free.
- `guarded` is only reset at new day when it was non-zero, and the per-guard attack count is read but the turn penalty does not scale with it.
