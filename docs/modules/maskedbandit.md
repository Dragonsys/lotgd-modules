# Masked Bandit

`classic-lotgd/maskedbandit.php` · **Category:** Forest Specials · **Version:** 1.1 · **Author:** Robert
**Requires:** None
**Source:** maskedbandit098.zip from dragonprime-reborn.ca

## Summary
A tiny forest event: a bandit steals a random amount of gold. No choices.

## Resurrection compatibility
**Not planned for conversion.** A small penalty or joke screen with almost no text.

## What it does
- Forest special event (weight 100).
- Picks a random amount between `mingold` and `maxgold` (defaults 50–200). If the player carries more gold than that, the bandit takes it (logged in the debug log). Otherwise a shadow passes and nothing happens.

## Settings
| Setting | Description | Default |
|---|---|---|
| mingold | Minimum gold the bandit steals (10–90) | 50 |
| maxgold | Maximum gold the bandit steals (100–500) | 200 |

## Player preferences
None.

## Hooks
- Event hook `forest`, chance 100.

## Database & files
None.

## Notes
- Players carrying little gold are never robbed, so the event is harmless to low-level characters.
