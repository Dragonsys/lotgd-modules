# Book of Death

`classic-lotgd/bookofdeath.php` · **Category:** Forest Specials · **Version:** 0.1 · **Author:** Danny Moules (Rushyo)
**Requires:** None (uses `alignment` if active)
**Source:** lotgd-archivist/1.x_modules (rushyo_modules)

## Summary
A gamble event in the forest and on travel: a skin-bound "Book of Death" that either kills the reader outright or, after costing forest fights, grants a reward. With the alignment module, reading it makes you more evil and trying to burn it makes you more good (and dead).

## What it does
- Event in the forest and during travel, chance 100 in both.
- Choices:
  - **Read from the book** – `deathodds` % chance (default 50) of instant death (gold kept). Otherwise roll 1–6:
    - 1: the player is thrown out; no effect.
    - 2: + `goodbonus` charm (default 3).
    - 3: + experience equal to 10% × `goodbonus` of current experience (30% by default).
    - 4: a conjured skeleton companion (HP level×bonus) if companions are enabled, otherwise a 5-round skeleton horde buff.
    - 5: +1 permanent max HP.
    - 6: + `goodbonus` gems.
    - Each of 2–6 costs `lostturns` forest fights (default 2) and, with `alignment` active, shifts alignment by -`evilness` (default 3).
  - **Burn the book** (only if `burnable` is on; default on when `alignment` is active at settings load) – always kills the player and destroys all gold; with `alignment`, + `goodness` alignment (default 3).
  - **Flee** – nothing happens.

## Settings
| Setting | Description | Default |
|---|---|---|
| lostturns | Forest fights lost for reading a chapter | 2 |
| goodbonus | Size of the helpful bonuses | 3 |
| deathodds | Chance of instant death (%) | 50 |
| burnable | Enable "Burn the book" (always kills) | 1 if alignment active, else 0 |
| evilness | Evil alignment shift from reading (alignment only) | 3 |
| goodness | Good alignment shift from burning (alignment only) | 3 |

## Player preferences
None.

## Hooks
- Event hooks `forest` and `travel` – chance 100.

## Database & files
- Includes `modules/alignment/func.php` at load when `alignment` is active (uses `align()`, which the repo's version has).

## Notes
- Forest fights are subtracted without a check, so turns can go negative.
- The experience reward is large (30% of current experience by default) for a 50/50 gamble.
- Event chance 100 in both forest and travel makes it very frequent relative to typical events.
- A colour code in the skeleton horde start message is malformed (`` `\Using ``).
