# IItems - Crate Drop Gypsy Integration

`improbable-island/modules/iitems_crates_gypsy.php` · **Category:** IItems · **Version:** 2009-09-28 · **Author:** Dan Hall, aka Caveman Joe, improbableisland.com
**Requires:** None declared (needs `iitemcrates`)
**Source:** lotgd-archivist/Improbable-Island

## Summary
Lets players buy a list of every supply crate location from the gypsy (II's "Comms Hut" old man).

## What it does
- At the gypsy, if any crates from `iitemcrates` exist, the old man mentions how many there are and offers "Find Crates" for `cost` gems (cigarettes, default 4).
- Paying shows the X,Y coordinates of every crate on the map. Without enough gems the player is told so and nothing is charged.
- Return nav goes to the village.

## Settings
| Setting | Description | Default |
|---|---|---|
| cost | Cost in cigarettes (gems) to see all crate locations | 4 |

## Player preferences
None.

## Hooks
- `gypsy` – adds the offer and nav.

## Database & files
None. Reads the `crates` setting of `iitemcrates`.

## Notes
- The `gypsy` hook exists in stock `gypsy.php`, so this would work on a stock server running `iitemcrates` (which itself needs II's worldmapen).
- If the `crates` setting is empty or not an array, `foreach` throws warnings.
- Once the player pays, the page does not confirm that any crates still exist; it assumes the gypsy only made the offer because some do.
