# Secret Laboratory

`classic-lotgd/secretlab.php` · **Category:** PQcomp · **Version:** 2.21 · **Author:** Lonny Luberts
**Requires:** None
**Source:** secretlab.zip from dragonprime-reborn.ca

## Summary
A forest special where the player mixes three of six coloured chemicals into a potion and drinks it. The total strength of the mix decides the outcome, from a small penalty through buffs and extra turns up to being blown up and killed.

## What it does
- Forest event (chance 100, no daily limit): a small brick building; **Enter** or **Continue On**.
- Inside, the player sees a picture and six clickable bottles (Blue, Green, Yellow, Red, Orange, Violet; also in the nav). Each visit re-rolls the strength of all six jars (each a random value up to 25, one jar always forced to 25, sometimes one or two more).
- Each bottle added gives a reaction message hinting at its strength (jar value plus -2..+2). The used jar's strength is then reset to 1-5, so repeating a jar is weak.
- After the third bottle the player drinks the potion. By total strength:
  - under 10: nothing; 10-14: lose 1 turn or spirits set to -2; 15-19: lose 3-6 charm; 20-24: lose up to 3 turns
  - 25-29: +4-9 charm; 30-34: +1-2 turns; 35-39: attack or defence x1.25 buff for 100 rounds; 40-44: +2-4 turns
  - 45-49: x1.33 buff for 150 rounds; 50-54: +1 max HP or +50 HP; 55-59: x1.5 buff for 200 rounds
  - 60-64: HP cut to 75%; 65-69: small explosion, HP cut to 5%; 70+: explosion, player dies (morgue module records the cause if active).
- **Install:** the module expects its images in the game's `images/` folder. Copy `modules/secretlab/images/*.gif` there.

## Settings
None declared. Hidden settings `jar1`-`jar6` hold the current jar strengths (shared by all players).

## Player preferences
None declared. Hidden prefs used: `oldjar` (last picture shown), `mix` (bottles added this visit), `strength` (running total).

## Hooks
- Event hook `forest` (chance 100): the building encounter.
- `dohook` is an empty stub; no other hooks.

## Database & files
No tables. Code is split into `modules/lib/secretlab.php` (page logic) and `modules/lib/secretlab_func.php` (display helpers). Images bundled in `modules/secretlab/images/`.

## Notes
- The jar strengths are module settings, so players in the lab at the same time affect each other's jars (the author says this is intended).
- `strength` is only reset when a potion is drunk. A player who leaves after one or two bottles carries that strength into the next visit, which can push the next mix higher than expected.
- The morgue kill date uses `date("Y-m-D h:m:s")`, which gives a weekday name and the month in place of minutes.
- Any op not recognised redirects to the fatal explosion; only reachable by stale/forged links, which forced navigation blocks.
