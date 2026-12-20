# Trogdor the Burninator

`classic-lotgd/trogdor.php` · **Category:** Forest Specials · **Version:** 1.01 · **Author:** Chris Vorndran
**Requires:** None
**Source:** trogdor.zip from dragonprime-reborn.ca

## Summary
A joke forest event (Homestar Runner's Trogdor): investigating a strange light either gets the player burninated (killed) or gives them a gem. A Hall of Fame page ranks the most-burninated players.

## What it does
- Forest special event (weight 100). Choices: **Investigate** or **Walk Away**.
- Investigate rolls 1–6:
  - 1–2 (1 in 3): the player dies (no experience or gold loss in this module), the burn counter goes up and a news line is posted.
  - 3–6 (2 in 3): +1 gem ("it's Trogdor's birthday").
- Hall of Fame: **BURNiNATiON Ranks** shows the top 25 players by times burninated.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| burn | Times this player has been burninated | 0 |

## Hooks
- `footer-hof` – BURNiNATiON Ranks link.
- Event hook `forest` – the Trogdor event, chance 100.

## Database & files
No tables; the ranking joins `accounts` with `module_userprefs`.

## Notes
- Death here does not take the usual experience/gold penalty, so the gem outcome makes Investigate a good bet for most players.
