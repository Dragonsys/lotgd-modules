# Improbable Railway - Peddler

`improbable-island/modules/rail_peddler.php` · **Category:** Improbable Rail · **Version:** 2010-05-09 · **Author:** Sylvia Li
**Requires:** None declared; needs improbablehousing, iitems and the `rail/` helper folder
**Source:** lotgd-archivist/Improbable-Island

## Summary
A shady peddler in the Grand Concourse dwelling who sells the leather card case needed to start collecting rail playing cards. A one-time purchase that opens up the rest of the rail card game.

## What it does
- In one fixed dwelling room (house 257, room 0 in `rail/lib.php`), a player with at least `peddlerprice` gems (default 10 "cigs") and no `cardcase` item gets a 1-in-5 roll per visit: two results are flavour text, two show nothing, and one (1 in 5) is the peddler offering the case.
  - **Buy the case** – gives the `cardcase` item and costs `peddlerprice` gems.
  - **Pass on the offer** – nothing.
- Players who already own a case trigger the `railpeddler-hascase` hook instead, which `rail_surprise` uses for rumours.
- No daily limit on encounters.

## Settings
| Setting | Description | Default |
|---|---|---|
| peddlerprice | Cost of the card case in cigarettes (gems) | 10 |

## Player preferences
None.

## Hooks
- `improbablehousing_interior` – the peddler encounter in the concourse room.

Raises `railpeddler-hascase` (passes the hook args with `hid`, `rid`).

## Database & files
Uses `modules/iitems/lib/lib.php` and `modules/rail/lib.php`. The `cardcase` item must be defined in IItems.

## Notes
- Needs Improbable Island's improbablehousing and iitems; the location is a live-game dwelling id.
- The buy step does not check gems or whether the player already has a case. The offer only appears when both are fine, and forced navigation keeps players from skipping ahead.
