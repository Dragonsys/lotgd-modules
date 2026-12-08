# Cobblestone Cottage - Supporter Points

`improbable-island/modules/wcgpoints_supporterpoints.php` · **Category:** WCG Points · **Version:** 2010-10-08 · **Author:** Dan Hall AKA CavemanJoe, ImprobableIsland.com
**Requires:** None declared (needs wcgpoints)
**Source:** lotgd-archivist/Improbable-Island

## Summary
Rewards World Community Grid participation with donation (Supporter) points: a one-time bonus after 24 hours of WCG run time, then 5 points each time WCG reports new points. Needs wcgpoints.

## What it does
- When wcgpoints reports a points increase:
  - If the player already got the first reward: +5 donation points and a message.
  - Otherwise, if their WCG run time (`runtime` pref of wcgpoints) is above `initialrequirement` seconds: + `initialreward` donation points and a thank-you mail.
- Adds a "Free Supporter Points" line to the cottage's feature list.

## Settings
| Setting | Description | Default |
|---|---|---|
| initialrequirement | Required seconds of WCG run time for the first reward | 86400 |
| initialreward | Supporter Points granted as the initial reward | 500 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| gotfirst | Player has received the initial points | 0 |

## Hooks
- `wcgpoints_increased` – grants the points.
- `wcg-features-desc` – describes the feature.

## Database & files
None.

## Notes
- Because wcgpoints does not stop several game accounts linking the same WCG account, each of those accounts can collect the 500-point bonus and the daily 5 points.
- The thank-you mail says "500 Supporter Points" regardless of the `initialreward` setting.
