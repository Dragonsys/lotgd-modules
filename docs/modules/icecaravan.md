# Ice Caravan

`classic-lotgd/icecaravan.php` · **Category:** Travel · **Version:** 1.3 · **Author:** Shannon Brown
**Requires:** icetown 1.3

## Summary
Seasonal ticketed transport to the Ice Town. During a configurable window (default 21 days from December 15), players holding a day ticket can ride a caravan from any village to the Ice Town and back.

## Resurrection compatibility
**Not planned for conversion.** The caravan only runs for a holiday season, and I decided not to offer holiday or seasonal modules on Resurrection Enhanced.

## What it does
- **Season:** once per game day (`newday-runonce`), works out whether the caravan is running (from `activate` for `days` days) and whether tickets can be handed out (from 4 days before opening through the whole run). Stores these in `canvisit` / `canticket`. If the caravan isn't running and `icetown`'s standard travel is off, every account located in the Ice Town is moved back to the capital.
- **Tickets:** this module doesn't sell tickets itself; `calletrader` sells them (for `ticketcost`, default 5 gold) and `calleman` hands them out at random, when `canticket` is on.
- **Riding:** in any village except the Ice Town (and not "world"), a player with a ticket while the caravan runs sees "Ride the Caravan to <Ice Town>" under the village gates; riding moves them there and remembers where they came from. In the Ice Town, ticket holders see "Ride the Caravan back to <origin>".
- **New day:** during the season, today's ticket is cleared. A player who is still in the Ice Town with a ticket keeps a `hadticket` flag so they can still ride home.

## Settings
| Setting | Description | Default |
|---|---|---|
| activate | Activation date for special event (mm-dd) | 12-15 |
| days | How many days it is open | 21 |
| ticketcost | Gold ticket sellers charge (used by `calletrader`) | 5 |
| canvisit | Can players visit (computed daily) | No |
| canticket | Can players get random tickets (computed daily) | No |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| fromvillage | Which village the player travelled from | Degolburg |
| hasticket | Does the player have a ticket today | No |

Also uses an undeclared pref `hadticket` (carried-over ticket for players stuck in the Ice Town).

## Hooks
- `village` — ride links to/from the Ice Town.
- `newday` — clears tickets, sets `hadticket`.
- `newday-runonce` — recomputes season status and evacuates the Ice Town after the season.

## Database & files
No tables. Updates `accounts.location` directly when the season ends.

## Notes
- Uses `split()`, removed in PHP 7; the daily status update will fatal on modern PHP.
- `icetown` reads `canvisit` from this module to decide whether the town is a valid location.
- The evacuation SQL uses the Ice Town name unescaped (admin setting).
- Hardening: the ride op checks neither the ticket nor the season. It counts on the village link being shown only to ticket holders while the caravan runs.
