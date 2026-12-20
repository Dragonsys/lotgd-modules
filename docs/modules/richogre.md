# Deedee's Rich Ogre

`classic-lotgd/richogre.php` · **Category:** Forest Specials · **Version:** 1.0 · **Author:** Deedee - Built with Module Builder by Lonny Luberts
**Requires:** None
**Source:** SEDD_RichOgre.zip from dragonprime-reborn.ca

## Summary
A forest event where the player can follow a careless ogre: either pick up gold he drops or have gold taken by him. The amount is based on one of the player's stats.

## Resurrection compatibility
**Not planned for conversion.** The same event as `dpr` moved to the forest, where it never appears on servers with more than one village.

## What it does
- Forest event, weight 100, but only when the cities module is **not** active (weight 0 otherwise).
- **Continue on your way:** nothing happens.
- **Follow Ogre:** with `chance` percent (default 50) the player gains gold, otherwise loses gold. The amount is `baseperc` percent (default 50) of the stat chosen in `basestat` (default max hitpoints), capped at the gold the player is carrying.

## Settings
| Setting | Description | Default |
|---|---|---|
| basestat | Stat the amount is based on (charm, max hitpoints, dragon kills, attack, defense) | maxhitpoints |
| baseperc | Percent of the stat used | 50 |
| chance | Percent chance of the good outcome | 50 |

## Player preferences
None.

## Hooks
- Event hook `forest`: weight 100 when cities is inactive.

## Database & files
None.

## Notes
- The "Dragonkills" option uses the key `dragonKills`, which does not exist (`dragonkills`), so it always gives 0 gold.
- Because the gain is capped at gold on hand, a player carrying no gold gains nothing.
- The cities check looks like an oversight; on multi-village servers the event never fires.
