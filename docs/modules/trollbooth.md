# The Troll Booth

`classic-lotgd/trollbooth.php` · **Category:** Travel Specials · **Version:** 1.0 · **Author:** ThriceBornPhoenix
**Requires:** None (more frequent with `racetroll`)
**Source:** trollbooth.zip from dragonprime-reborn.ca

## Summary
A travel event: a troll's toll booth on the road between villages. Non-trolls pay a toll or try to sneak past; trolls can mind the booth themselves and rob passers-by.

## What it does
- Travel special event. Chance 20 without the `racetroll` module; with it, 100 on roads to or from the troll home village and 60 elsewhere.
- The toll is a random level × 25 to level × 40 gold.
- **Non-trolls**:
  - **Pay up** (only offered if they have enough gold): pay the toll.
  - **Sneak by**: 1 in 3 chance to get past (1 in 2 for Thief Skills specialists). Otherwise the troll takes the toll; if the player cannot afford it he takes all their gold and halves their HP; broke players are let go.
- **Trolls** (race "Troll", with forest fights left) can take over the booth (1 forest fight), roll 0–3:
  - 0: nothing happens and forest fights are halved.
  - 1: rob an adventurer for level × 10–15 gold.
  - 2: the city watch chases them back to the village they started from.
  - 3: rob a merchant for level × 15–25 gold.

## Settings
None.

## Player preferences
None.

## Hooks
- Event hook `travel` – chance from `trollbooth_checkroad()`.

## Database & files
None.

## Notes
- The toll is passed in the link (`cost=`) and trusted; forced navigation prevents changing it.
- The "Sorry" branch uses `==` instead of `=` when clearing `specialinc` (harmless, since core clears it when no links are added).
- If the destination is unknown the text says the road leads to "Hell".
