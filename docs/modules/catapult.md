# Improbable Travel Agents

`classic-lotgd/catapult.php` · **Category:** General · **Version:** 2008-06-24 · **Author:** Dan Hall, based loosely on the Travel Agent mod by Andrea Britt, which was based on HitchHike by Shannon Brown
**Requires:** None
**Source:** catapult.zip from dragonprime-reborn.ca

## Summary
A comic travel agency (from Improbable Island) that catapults the player to any other village for gold. Budget tickets leave the player at 1% of their hitpoints.

## Resurrection compatibility
**Not planned for conversion.** Only matters with Cities (`cities`), which is not planned because the Villages module replaces it.

## What it does
- Village nav "Visit the Travel Agents" in every village (fight section).
- Prices: budget = `basecost` + `cost` × level (default 500 + 50 × level); first class = twice that. Text calls the currency "Requisition", but gold is charged.
- The player picks any other valid location (from the `validlocation` hook):
  - Budget: hitpoints become 1% of current (minimum 1).
  - First class: hitpoints become 90% of current (minimum 1).
- The player's location is changed directly and they return to the village there.

## Settings
| Setting | Description | Default |
|---|---|---|
| basecost | Base ticket cost | 500 |
| cost | Additional cost per level | 50 |

## Player preferences
None.

## Hooks
- `village`: travel agent nav.

## Database & files
None.

## Notes
- A player with exactly the budget price in gold gets no navs at all (the checks are `<` and `>`), leaving them stuck on the page.
- Travel bypasses the cities module's travel-turn costs and dangers.
- Location names are put in the URL with `htmlentities()` instead of `urlencode()`; names with spaces or special characters may not round-trip correctly.
- `catapult_run()` ends with `return $args;` on an undefined variable (harmless).
