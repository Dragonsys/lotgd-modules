# Raven Swoop

`classic-lotgd/ravenswoop.php` · **Category:** Forest Specials · **Version:** 1.0 · **Author:** Robert
**Requires:** None
**Source:** ravenswoop098.zip from dragonprime-reborn.ca

## Summary
A short, always-negative forest event: a raven swoops at the player with one of four small penalties.

## Resurrection compatibility
**Not planned for conversion.** It is a small penalty or joke screen with almost no text.

## What it does
- Forest event, weight 100. No choices. Equal chance (2 in 8 each) of:
  - −1 charm (bird droppings on armour)
  - HP × 0.95
  - −1 forest fight
  - HP × 0.75

## Settings
None.

## Player preferences
None.

## Hooks
- Event hook `forest` — chance 100.

## Database & files
None.

## Notes
- Charm and turns can go below 0; HP is multiplied without rounding (fractional HP).
