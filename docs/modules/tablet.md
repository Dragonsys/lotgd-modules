# the Tablet

`classic-lotgd/tablet.php` · **Category:** Gardens · **Version:** 1.1 · **Author:** Robert
**Requires:** None
**Source:** tablet0980.zip from dragonprime-reborn.ca

## Summary
Flavour only: a memorial stone tablet in the Gardens dedicated to the heroes of a city who fell to the Green Dragon.

## What it does
- Adds "the Tablet" under "View" in the Gardens. The page shows a short inscription naming the city from `village`, with a link back to the Gardens. No game effects.

## Settings
| Setting | Description | Default |
|---|---|---|
| village | City the tablet is dedicated to | game's village name |

## Player preferences
None.

## Hooks
- `gardens` – adds the nav.

## Database & files
None.

## Notes
- The `village` setting does not follow village renames (no `changesetting` hook).
