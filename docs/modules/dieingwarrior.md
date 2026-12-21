# Dieing Warrior

`classic-lotgd/dieingwarrior.php` · **Category:** Graveyard Specials · **Version:** 1.2 · **Author:** Robert
**Requires:** None
**Source:** dieingwarrior_v1x.zip from dragonprime-reborn.ca

## Summary
A small graveyard special: a dying warrior begs for water, and the outcome randomly costs or gains the player some favor with the underworld lord.

## Resurrection compatibility
**Not planned for conversion.** A small graveyard event that only gives or takes some favor.

## What it does
- Graveyard special event, weight 100. No player choice; the outcome is rolled 1–6:
  - 1–2 (33%): the player gives him water; the lord is displeased and the player loses favor.
  - 3 or 4–5 (50%): nothing happens.
  - 6 (17%): the player taunts him; the lord is pleased and the player gains favor.
- The favor amount is random between `minfavor` and `maxfavor` (default 5–10).

## Settings
| Setting | Description | Default |
|---|---|---|
| lordname | Name of the underworld Lord | Ramius |
| minfavor | Minimum favor to gain or lose (1–10) | 5 |
| maxfavor | Maximum favor to gain or lose (1–25) | 10 |

## Player preferences
None.

## Hooks
- Event hook `graveyard` – the encounter, chance 100.

## Database & files
None.

## Notes
- Favor can go below 0 on the losing outcome.
- One line hardcodes "Ramius" instead of using `lordname`.
