# Add HOF

`classic-lotgd/addhof.php` · **Category:** General · **Version:** 1.0 · **Author:** Shannon Brown
**Requires:** None
**Source:** lotgd-archivist/1.x_modules (gemdust_wayback)

## Summary
Adds a "Hall of Fame" link to the village, the shades and the graveyard so players can reach the Hall of Fame from more places, including while dead.

## What it does
- Adds a nav link **Hall of Fame** pointing to the core `hof.php` in the village, in the shades and in the graveyard.
- Nothing else: no choices, costs or daily limits.

## Settings
None.

## Player preferences
None.

## Hooks
- `village` – adds the Hall of Fame nav.
- `shades` – same.
- `graveyard` – same.

## Database & files
None.

## Notes
- The link is added under whatever nav heading is current when the hook runs, so its position in the menu depends on the other modules.
