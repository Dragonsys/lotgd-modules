# Pvps to forest fights

`classic-lotgd/pvpstoforest.php` · **Category:** Forest Specials · **Version:** 1.0 · **Author:** Damien
**Requires:** None
**Source:** pvpstoforest.zip from dragonprime-reborn.ca

## Summary
A forest event where a hobbit woman trades the player's remaining PvP fights for extra forest fights.

## Resurrection compatibility
**Not planned for conversion.** I'm leaving this PvP-for-forest-fights trade unconverted.

## What it does
- Forest event, weight 100.
- Offers three deals: 1 PvP for `onepvp` forest fights (default 1), 2 PvPs for `twopvps` (default 3), 3 PvPs for `threepvps` (default 5), or "Forget it".
- If the player has enough PvP fights, they are exchanged. If not, she "punishes" the player: −1 forest fight, or if none left −1 charm, or if no charm +20 hit points.
- The deal is handled on the module's run page; "Return to the forest" afterwards.

## Settings
| Setting | Description | Default |
|---|---|---|
| onepvp | Forest fights for 1 PvP | 1 |
| twopvps | Forest fights for 2 PvPs | 3 |
| threepvps | Forest fights for 3 PvPs | 5 |

## Player preferences
None.

## Hooks
- Event hook `forest` (weight 100).

## Database & files
None.

## Notes
- The nav labels read "Give N forest fights", which describes the reward, not what the player gives.
- `runevent` calls `page_header()` and `page_footer()` itself, which is unusual for an event (the forest page has already started); the event page ends there.
- The event fires regardless of whether the player has PvP fights left, and there is no daily limit apart from the event chance.
- Some text contains crude innuendo.
