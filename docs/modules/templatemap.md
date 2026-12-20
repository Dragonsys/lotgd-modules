# template Map

`classic-lotgd/templatemap.php` · **Category:** Maps · **Version:** 20050404 · **Author:** sixf00t4
**Requires:** cartographer 20050318 (Sixf00t4)
**Source:** cartographer.zip from dragonprime-reborn.ca

## Summary
A template for writing map add-ons for the Cartographer module, not a finished module. An admin copies it, replaces the placeholders `TEMPLATEPLACE` and `TEMPLATEFILE`, and gets a map that unlocks a village nav once bought.

## Resurrection compatibility
**Not planned for conversion.** A coding template for `cartographer` add-ons, which are not planned.

## What it does
- In the village, blocks the nav `runmodule.php?module=TEMPLATEFILE` unless the player owns this map.
- At the Cartographer (hook `maps-cartographer`), players with at least `dksneeded` DKs see a "TEMPLATEPLACE" entry. They can buy the map for `gemcost` gems and `goldcost` gold; owning it unblocks the village nav.

## Settings
| Setting | Description | Default |
|---|---|---|
| gemcost | Cost in gems for map | 2 |
| goldcost | Cost in gold for map | 3000 |
| dksneeded | DKs needed to buy a map | 0 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| hasmap | Has a map to TEMPLATEPLACE? | 0 |

## Hooks
- `village` – blocks the target nav without a map.
- `maps-cartographer` – adds the map to the Cartographer's list.

## Database & files
None. Reads the cartographer setting `cartographername`.

## Notes
- Activating it unchanged only adds a "TEMPLATEPLACE" map that blocks a non-existent link. Rename the file and functions (and all `templatemap` strings) when making a real map module.
