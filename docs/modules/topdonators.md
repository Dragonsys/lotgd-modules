# Top Donators

`classic-lotgd/topdonators.php` · **Category:** PQcomp · **Version:** 1.02 · **Author:** Lonny Luberts
**Requires:** None
**Source:** topdonators98.zip from dragonprime-reborn.ca

## Summary
Adds a "Top Donators" page to the Hall of Fame listing the ten players with the most donation points.

## What it does
- Adds **Top Donators** under a "Donators" heading in the Hall of Fame navigation.
- The page lists names (no amounts) of up to ten accounts with `donation > 0`, highest first, with links back to the HoF and village.

## Settings
None.

## Player preferences
None.

## Hooks
- `footer-hof` – nav link.

## Database & files
Reads `accounts.donation`.

## Notes
- Always prints ten numbered lines; with fewer donators the remaining lines are blank ("7) ").
- Shows who has donated, which some players may consider private.
