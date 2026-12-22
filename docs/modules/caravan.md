# Caravan Module

`classic-lotgd/caravan.php` · **Category:** Travel · **Version:** 1.2 · **Author:** Shannon Brown
**Requires:** ghosttown 1.0, moons 1.0

## Summary
Seasonal travel to the Ghost Town: for a window each year (by default from 24 October for 14 days, i.e. around Halloween) players holding a ticket can ride a caravan from any village to the Ghost Town and back. Can optionally also open when moons are new.

## Resurrection compatibility
**Not planned for conversion.** The caravan only runs for a window each year, around Halloween, and I'm not offering seasonal modules on Resurrection Enhanced.

## What it does
- **Status (checked once per game day and whenever a moon cycle changes):**
  - `canvisit` is on from the `activate` date (mm-dd, default 10-24) for `days` days (default 14).
  - `canticket` (free tickets from `calleman`) is on from 4 days before the activation date up to it, and during the whole open period.
  - If `moon` is on and the date window is closed, it also opens when the only enabled moon is new, or when two or more moons are new (a moon counts as new in the first 12% of its cycle, from the `moons` module settings).
  - If `ghosttown` is inactive, both are off.
  - When closed, every account whose location is the Ghost Town is moved back to the capital.
- **Tickets** are bought from Vernon (`calletrader`, `ticketcost` gold, default 5) or given by `calleman`.
- **Village:** with a ticket and the caravan running, any village except the Ghost Town (and not "world") shows a gate nav "Ride the Caravan to <Ghost Town>". The ticket is kept and valid for the return trip and further trips that day. In the Ghost Town, players with a ticket (or who had one when the day changed) get "Ride the Caravan back to <origin village>".
- **New day:** while the caravan is open, tickets are cleared each new day. A player who wakes up in the Ghost Town with a ticket keeps a "had ticket" flag so they can still ride back.

## Settings
| Setting | Description | Default |
|---|---|---|
| activate | Activation date for the event (mm-dd) | 10-24 |
| days | Days it stays open (1–28) | 14 |
| moon | Also open when two moons are new | 0 |
| ticketcost | Gold ticket sellers charge | 5 |
| canvisit | Can players visit (set automatically) | 0 |
| canticket | Can players get random tickets (set automatically) | 0 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| fromvillage | Village the player travelled from | Degolburg |
| hasticket | Player has a ticket | 0 |

## Hooks
- `newday-runonce` – recalculates open/ticket status and evacuates the Ghost Town when closed.
- `moon-cyclechange` – same recalculation.
- `newday` – clears tickets while open; tracks `hadticket`.
- `village` – adds the ride-there / ride-back navs.

## Database & files
None of its own; updates `accounts.location` when the event closes.

## Notes
- Uses `split()`, removed in PHP 7; the status update will fatal on modern PHP.
- Uses an undeclared pref `hadticket`; moon flags `$moonNisnew` are never initialised (notices only).
- Tickets bought outside the open period are not cleared until a new day while it is open.
- Village names go into the evacuation SQL unescaped (a name with an apostrophe would break the query).
