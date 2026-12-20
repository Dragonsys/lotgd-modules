# Extra Travels

`classic-lotgd/extratravels.php` · **Category:** Lodge · **Version:** 1.0 · **Author:** Oliver Brendel, based on Extra Forest Fights by Eric Stevens
**Requires:** cities 1.0
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
A Hunter's Lodge purchase that gives one extra city-to-city travel per game day for a set number of days, modelled on the core Extra Forest Fights lodge item.

## Resurrection compatibility
**Not planned for conversion.** Only matters with Cities (`cities`), which is not planned because the Villages module replaces it.

## What it does
- Lodge link "Travels (100 points)". The shopkeeper lists current purchases and days left.
- Buying costs `points` donation points (default 100) and adds a purchase lasting `length` game days (default 30). At most `maxactive` purchases (default 5) can run at once.
- If `extend` is on, each existing purchase can be extended by another `length` days for the same price.
- Each new day, every active purchase lowers the cities module's `traveltoday` count by 1 (an extra travel) and counts its days down; expired purchases are removed with a message.
- Adds a line to the Lodge's points description (`pointsdesc`).
- Migrates old data stored in `donationconfig['extratravels']` into the module pref.

## Settings
| Setting | Description | Default |
|---|---|---|
| points | Points per purchase | 100 |
| length | Game days a purchase lasts | 30 |
| maxactive | Purchases allowed at the same time | 5 |
| extend | Allow players to extend existing purchases | (none, see Notes) |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| currentbuys | Current purchases (serialized, view only) | (empty) |

## Hooks
- `lodge`: purchase link.
- `pointsdesc`: description in the Lodge points list.
- `validateprefs`: serializes the pref when edited.
- `newday`: grants the travels and counts down.

## Database & files
None.

## Notes
- Uses `each()`, removed in PHP 8; the new-day and shop code fail on PHP 8.
- The `extend` setting is written `bool,0` instead of `bool|0`, so it has no proper default.
- `confirm` and `extend` deduct points without re-checking the balance or the purchase limit; they rely on the nav flow.
