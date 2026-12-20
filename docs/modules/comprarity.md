# Companions Rarity

`classic-lotgd/comprarity.php` · **Category:** Companions · **Version:** 1.0 · **Author:** Iori, based on Mount Rarity by Red Yates
**Requires:** None (core companions, 1.1.x)
**Source:** comprarity.zip from dragonprime-reborn.ca

## Summary
Makes each mercenary-camp companion available only on some days, by a per-companion percentage chance, modelled on the Mount Rarity module.

## What it does
- **Each game day** (`newday-runonce`): for every active companion, rolls 1–100; if the roll is above the companion's `rarity`, it is marked unavailable for the day, otherwise available.
- **Mercenary camp** (`alter-companion`): an unavailable companion has its buy nav blocked and its cost and description removed. It is hidden entirely unless `showout` is on, in which case it is listed with "- unavailable today".

## Settings
| Setting | Description | Default |
|---|---|---|
| showout | Show missing companions? | 0 |

## Player preferences
None. Per-companion objprefs (set in the companion editor):

| Preference | Description | Default |
|---|---|---|
| rarity | Percentage chance of the companion being available each day (1–100) | 100 |
| unavailable | Is the companion unavailable today (set by the module) | 0 |

## Hooks
- `newday-runonce`: daily availability roll.
- `alter-companion`: hides or marks unavailable companions.

## Database & files
Reads `companions`; uses module objprefs of type `companions`.

## Notes
- Only the buy nav is blocked; a player who already has the companion keeps it.
