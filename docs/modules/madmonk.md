# The Mad Monk

`classic-lotgd/madmonk.php` · **Category:** Forest Specials · **Version:** 1.0 · **Author:** ges
**Requires:** None
**Source:** madmonk.zip from dragonprime-reborn.ca

## Summary
A forest event where the player finds a monk in a ruined tower. Fighting and beating him gives experience and "scrolls of ancient wisdom" that add specialty uses, optionally in specialties other than the player's own.

## What it does
- Forest event with chance 100; no daily limit.
- Choices: **Approach** (starts a fight) or **Leave** (nothing happens).
- The Mad Monk is level (player level - 1) with attack = player attack x `atk`, defense = player defense x `def` and hit points = player max HP x `hp`. Each round he shouts one of five random taunts. Running is offered by the fight navs.
- **Win:** +10% of current experience. Then, if the player has a specialty, 1 to `mxs` scrolls are found:
  - `aug` off: each scroll calls `increment_specialty` for the player's own specialty.
  - `aug` on: each scroll goes to a random specialty from the `specialtynames` hook (the player's specialty is switched temporarily and restored afterwards). If `rdm` is on, all scrolls in the bundle use the first random specialty; if off, each scroll rolls its own.
  - A player with no specialty cannot read the scrolls.
- **Lose:** dies, loses 10% experience, news entry, nav to the Shades. Gold is not taken.

## Settings
| Setting | Description | Default |
|---|---|---|
| aug | Allow players to receive knowledge outside their specialty | 1 |
| rdm | All scrolls in a bundle are for the same specialty | 1 |
| mxs | Maximum number of scrolls to find | 3 |
| atk | Monk attack as a multiple of the player's attack (0–2) | 1.3 |
| def | Monk defense as a multiple of the player's defense (0–2) | 1.3 |
| hp | Monk hit points as a multiple of the player's max HP (0–2) | 1.2 |

## Player preferences
None.

## Hooks
- Event hook `forest` – chance 100.

## Database & files
Uses `lib/increment_specialty.php` and the `specialtynames` hook.

## Notes
- `$colors` is never defined, so the color lookups produce undefined-variable notices and fall back to grey; `$skills` is fetched but unused.
- At player level 1 the monk's level is 0.
- With `aug` on, the player can gain uses in a specialty they do not have; how that is shown depends on the specialty modules.
