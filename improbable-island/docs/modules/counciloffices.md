# Council Offices

`improbable-island/modules/counciloffices.php` · **Category:** Council Offices · **Version:** 2012-02-25 · **Author:** Cousjava
**Requires:** cityprefs (Improbable Island version, for `modules/cityprefs/lib.php` and the `cityprefs` table)
**Source:** lotgd-archivist/Improbable-Island

## Summary
An unfinished parcel-delivery job board: a "Council Offices" link in every Outpost hands out a parcel for another Outpost and pays requisition (gold) on delivery. It still prints debug text and never checks that the parcel reached its destination, so it is not ready for a live server.

## What it does
- **Village nav**: "Council Offices" under the fight nav heading. The entry text is flavoured for the Improbable Island Outposts (NewHome, Kittania, New Pittsburgh, Squat Hole, Pleasantville, Cyber City 404, AceHigh, Improbable Central); other city names get no description.
- **Get a parcel** (offered if the player has no parcel and has not delivered today): picks a random other city from the `cityprefs` table and offers pay of `baseprice + distancepayout × level × distance`, using a hard-coded table of distances between the eight Island Outposts (5 if the pair is not listed). Example: level 10, NewHome to Cyber City 404 (33) = 50 + 10×10×33 = 3,350.
- **Take**: stores destination and price in prefs.
- **Deliver parcel** (shown whenever the player holds a parcel): pays the stored price in gold, clears the parcel, marks delivered today and counts it.
- **Newday**: clears "delivered today" and increments `dayslost`.
- Using the one-shot teleporter (`oneshotteleporter` hook) loses the parcel and counts it as lost.

## Settings
| Setting | Description | Default |
|---|---|---|
| baseprice | Base amount paid | 50 |
| distancepayout | Average payout per square per level | 10 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| deliveredtoday | Delivered a parcel today | 0 |
| hasparcel | Holding a parcel | 0 |
| deliveryprice | Pay on delivery | 0 |
| destination | Destination of parcel | (empty) |
| parcelslost | Total parcels lost | 0 |
| parcelsdelivered | Total parcels delivered | 0 |
| dayslost | Days since last lost parcel | 0 |

## Hooks
- `village`: adds the Council Offices link.
- `newday`: resets `deliveredtoday`, increments `dayslost`.
- `oneshotteleporter` (Improbable Island hook): drops the parcel and counts a loss.

## Database & files
Reads `cityprefs` (cityid, cityname) via `get_cityprefs_cityid()` from `modules/cityprefs/lib.php`. Calls its own `modulehook("counciloffices")` at the bottom of every page.

## Notes
- **Logic exploit:** "Deliver parcel" is offered in any Outpost, including the one that issued it, and the destination is never compared with the player's location. A player can take a parcel and deliver it straight away for the full distance pay once per day. The "within 3 days" deadline is not enforced either; `dayslost` is counted but never used.
- Debug output ("cid is …", "Deliver to dest …") is still shown to players.
- `counciloffices_randcity()` uses `mysql_query`, `mysql_error`, `mysql_result` (removed in PHP 7) instead of the core `db_*` functions.
- Destination and pay are passed in the "Yes" link's query string; forced navigation stops players editing them, but the values are not recomputed server-side.
- Needs Island-specific city names, the `oneshotteleporter` hook and cityprefs; on stock core it would run with cityprefs installed but the distance table and descriptions would not match.
