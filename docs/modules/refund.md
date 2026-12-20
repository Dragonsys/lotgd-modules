# Estates Refund

`classic-lotgd/refund.php` · **Category:** General · **Version:** 1.0 · **Author:** Chris Vorndran
**Requires:** `house` (reads its `housesize` pref; not declared)
**Source:** house.zip from dragonprime-reborn.ca

## Summary
A one-off migration helper for servers that removed an Estates/housing district: every player who owns a house gets a fixed gold and gem refund once, on their next new day, with a system mail explaining why.

## Resurrection compatibility
**Not planned for conversion.** Only refunds players who own a house in the `house` module, which is not planned.

## What it does
- On each new day, if the player's `house` module pref `housesize` is above 0 and they have not been refunded yet, they receive `gold` (default 5000) gold and `gems` (default 50) gems, a "Refund!" system mail about the demolition of the Estates District, and a debuglog entry. The `refund` pref is then set so it only happens once.

## Settings
| Setting | Description | Default |
|---|---|---|
| gold | How much gold is refunded | 5000 |
| gems | How many gems are refunded | 50 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| refund | Has the user been refunded? | 0 |

## Hooks
- `newday` — pays the refund.

## Database & files
None.

## Notes
- It does not remove the house or check the actual house value; only enable it while actually closing the housing module, otherwise every house owner gets free gold and gems.
- The refund amount is the same for every house size.
