# City Prerequisites

`classic-lotgd/city_prerequisites.php` · **Category:** Cities · **Version:** 1.0.0 · **Author:** MarcTheSlayer, based on Iori's 'mountprereq'
**Requires:** city_creator 1.0.1
**Source:** Cities__city_creator_v1.0.1beta.zip from dragonprime-reborn.ca

## Summary
An add-on to City Creator that restricts travel to (and valid locations in) each city by dragon kills, alignment, charm, gender or available donation points, and lets players buy permanent access to a city with Lodge points.

## What it does
- Each city gets extra fields in the City Creator editor (see City preferences below).
- When the travel list or valid locations are built, a city is blocked if the player fails any configured condition:
  - DKs below low / between low and high / above high;
  - alignment the same way (only if the alignment module is active);
  - charm: a positive value is a minimum, a negative value a maximum;
  - gender (male only / female only);
  - at least N unspent donation points (skipped if the player has bought access).
- **Hunter's Lodge**: cities with a `donationcost` get a "Buy City Access" entry. Buying spends the points, records the city in `bought`, moves the player to that city and posts a news line. The Lodge incentives and points description pages list the prices.
- In the City Creator list the requirements of each city are shown in the Requirements column.
- When a city is deleted it is removed from every player's `bought` list (no refund).

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| bought | Cities bought at the Lodge (serialized list, view only) | (empty) |

City preferences (`prefs-city`, set per city in City Creator):

| Preference | Description | Default |
|---|---|---|
| dks | DK condition: Ignore / Below Low / Between / Above High | 0 |
| dkslo | Low dragon kills | (empty) |
| dkshi | High dragon kills | (empty) |
| alignment | Alignment condition: Ignore / Below Low / Between / Above High | 0 |
| alignlo | Low alignment | (empty) |
| alignhi | High alignment | (empty) |
| charmreq | Required charm (negative = maximum) | (empty) |
| sexreq | Gender: Ignore / Male / Female | 0 |
| donationreq | Required available donation points | (empty) |
| donationcost | Lodge point cost to buy permanent access | (empty) |

## Hooks
- `cityinvalidatecache`: clears its caches.
- `citydeleted`: removes the city from `bought` lists.
- `cityprerequisite`, `cityvalidlocations`: apply the conditions.
- `cityrequirements`: prints the conditions in the City Creator list.
- `lodge`, `lodge_incentives`, `pointsdesc`: access purchase and price listings.

## Database & files
Reads `cities` and `module_objprefs`; uses the data cache. No tables of its own.

## Notes
- **Bug:** the "Between" checks for DKs and alignment are written `mode == 2 && x < lo || x > hi` without brackets, so the `x > hi` test also applies in "Below Low" mode; with the high value left blank this blocks everyone with more than 0 DKs (or positive alignment).
- The `yes` purchase step does not re-check the point balance; it relies on the nav flow from the default step, which does.
- For a cost of exactly 1 the Lodge nav uses an undefined `$point` variable, so the word "point" is missing.
