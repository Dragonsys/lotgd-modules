# Amusement Park

`classic-lotgd/amusementpark.php` · **Category:** Amusement Park · **Version:** 1.12 · **Author:** Kalazaar, modularized by sixf00t4, debugged by DaveS
**Requires:** None declared; in practice needs `parkprizes` (stores the "entered" flag) and attraction modules to be useful
**Source:** amusementpark0.zip from dragonprime-reborn.ca

## Summary
The hub of the Amusement Park package: a village location with an entry fee, a chat area and three "streets" that other park modules (archery, rides, food stalls, prizes) hang their attractions on. On its own it is only an empty square.

## Resurrection compatibility
**Not planned for conversion.** I'm not converting the Amusement Park hub.

## What it does
- **Village**: a link (park name, under the market nav) when `parkopen` is on, either in every village or only in `loc` if `oneloc` is set.
- **Main gate**: until the player has a ticket for the day, a sign shows the price and a "Ticket Booth" nav.
  - Ticket costs `parkgold` gold (default 1000) and `parkgem` gems (default 1). If both are 0, entry is free.
  - A player with no gold and no gems has a 1 in 40 chance of a pity ticket; otherwise they are turned away. Not enough of either: turned away.
- **Inside**: the Entrance has a commentary area ("Park"), navs to Midway (`street1`), Rides N Stuff (`street2`), Refreshments (`street3`) and a park Hall of Fame. Attraction modules add their navs through the street hooks. A `street4` page exists but has no nav to it.
- **Leave the Park**: stamps the player's hand so they can come back the same day without paying again; the stamp is removed at the next new day.
- Park random events can trigger on entry pages with `parkchance`% chance (default 10), using the `amusementpark` event type.
- Superusers get Grotto and (with infinite days) New Day navs.
- The readme in `modules/amusementpark/readme.txt` only lists the versions of the package's other files (archery, broomsticks, cottoncandy, dragonride, drinksbooth, dropzone, dunkem, parkprizes, piestall, popcorn, strengthtest, thetent, tunneloflove).

## Settings
| Setting | Description | Default |
|---|---|---|
| parkopen | Is Park open? | No |
| oneloc | Only show the link in one location? | No |
| loc | If one location, where does it appear? | game's village name |
| parkname | Park Name | The Amusement Park (coloured) |
| ticketname | Name of the ticket seller | Laurana |
| ticketsex | Sex of the ticket seller | Female |
| parkgold | Gold to enter Park | 1000 |
| parkgem | Gems to enter Park | 1 |
| parkchance | Chance of an event (0–100) | 10 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| stamped | Did the player get their hand stamped for the day? | No |

## Hooks
- `village`: park link.
- `newday`: washes off the hand stamp.

Hooks it provides for other modules: `parktext`, `amusementpark-footer`, `amusementpark-street1` … `amusementpark-street4`, `amusementparkhof-header`, `amusementparkhof-footer`, and the `amusementpark` event type.

## Database & files
No tables. Uses the commentary section `Park`.

## Notes
- The paid-for flag is the `entered` pref of the **parkprizes** module, read and written here; that module must be installed for tickets to stick and reset daily.
- `$basetext` and the `ticketnav` text/schema are used but never defined (harmless notices).
- The park is closed by default (`parkopen` off).
