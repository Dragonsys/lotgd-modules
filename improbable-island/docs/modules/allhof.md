# HoF in All Villages

`improbable-island/modules/allhof.php` · **Category:** Administrative · **Version:** 1.0 · **Author:** DaveS, idea by Caesar
**Requires:** cities (Core)
**Source:** lotgd-archivist/Improbable-Island

## Summary
Adds a "Hall o' Fame" link to every village except the capital, so players do not have to travel to the capital to see the Hall of Fame.

## What it does
- In any village whose location is not the main village (`villagename` setting), adds "Hall o' Fame" (`hof.php?hof=1`) under the village's info nav heading.

## Settings
None.

## Player preferences
None.

## Hooks
- `village` – adds the Hall o' Fame link outside the capital.

## Database & files
None.

## Notes
- Runs on stock 1.1.x core with the `cities` module; nothing Improbable Island specific.
- `hof.php?hof=1` is a query string stock `hof.php` does not use; it just opens the normal Hall of Fame.
