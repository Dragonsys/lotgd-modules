# Cobblestone Cottage - Give Stamina at New Day

`improbable-island/modules/wcgpoints_newdaystamina.php` · **Category:** WCG Points · **Version:** 2010-10-08 · **Author:** Dan Hall AKA CavemanJoe, ImprobableIsland.com
**Requires:** None declared (needs wcgpoints and staminasystem)
**Source:** lotgd-archivist/Improbable-Island

## Summary
A Cobblestone Cottage feature: whenever World Community Grid reports new points for a player, they get extra Stamina at each new day for the next five game days. Needs wcgpoints and Improbable Island's Stamina system.

## What it does
- When wcgpoints reports a points increase of more than 1, sets `daysleft` to 5 and tells the player.
- At each Stamina new day with `daysleft` above 0: adds 100,000 Stamina (10% of the 1,000,000 bar), lowers `daysleft` by 1 and shows how many boosted days remain.
- Adds a "Stamina Boost" line to the cottage's feature list.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| daysleft | Game days of Stamina boost left | 0 |

## Hooks
- `wcgpoints_increased` – resets the 5-day boost.
- `stamina-newday` – applies the boost.
- `wcg-features-desc` – describes the feature in the cottage.

## Database & files
None.

## Notes
- The file also contains a full copy of the wcgpoints cottage page, verification and point-fetch functions (renamed to this module). Nothing links to them; they are dead code.
