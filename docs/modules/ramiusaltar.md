# Altar of Ramius

`classic-lotgd/ramiusaltar.php` · **Category:** Graveyard Specials · **Version:** 1.01 · **Author:** Enhas
**Requires:** None (`specialtydarkarts` optional)
**Source:** ramiusaltar.zip from dragonprime-reborn.ca

## Summary
A simple graveyard event: the dead player relights a candle at an altar to Ramius and gains a little favour. Dark Arts specialists can get double.

## Resurrection compatibility
**Not planned for conversion.** It is a simple graveyard event that only gives a little favor.

## What it does
- Random graveyard event (weight 75). No choices.
- The player gains a random `minfavor`–`maxfavor` favour (default 5–15).
- If `favorda` is on, `specialtydarkarts` is active and the player's specialty is Dark Arts ("DA"), the gain is doubled.

## Settings
| Setting | Description | Default |
|---|---|---|
| minfavor | Minimum favour that can be gained (1–20) | 5 |
| maxfavor | Maximum favour that can be gained (1–20) | 15 |
| favorda | Does Ramius favour Dark Arts players more (double gain) | 1 |

## Player preferences
None.

## Hooks
- Event hook `graveyard` — chance 75.

## Database & files
None.

## Notes
- No daily limit beyond the normal event chance; it can occur repeatedly during a day in the graveyard.
