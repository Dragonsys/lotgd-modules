# Foil Wench Part 3

`classic-lotgd/foilwench3.php` · **Category:** Forest Specials · **Version:** 1.0 · **Author:** DaveS, NightBorn; based on FoilWench
**Requires:** None
**Source:** foilwench3.zip from dragonprime-reborn.ca

## Summary
A Foilwench variant where she hits the player with a giant "wand": the player's specialty level goes up by one but hitpoints drop to 1. Only offered while the specialty level is below a configurable cap; once a day.

## What it does
- Forest event with chance `forest` (default 100); after one encounter per day (`done`) its chance is 0 until the next new day.
- Players without a specialty are turned away and nothing happens.
- Foilwench pinches the player's nose and checks the `skill` pref of the player's specialty module. If it is below `points` (default 10):
  - **Examine the Wand**: HP set to 1 and `increment_specialty()` raises the specialty by one. Logged in the debug log.
  - **Don't Examine the Wand**: nothing happens.
- At or above the cap she says the player does not need her help.

## Settings
| Setting | Description | Default |
|---|---|---|
| points | Specialty skill points at which Foil Wench stops incrementing | 10 |
| forest | Chance to encounter in the forest (1–100) | 100 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| done | Has the event happened today | (empty) |

## Hooks
- Event hook `forest` (chance from `foilwench3_chance()`).
- `newday`: resets `done`.

## Database & files
None.

## Notes
- Leftover debug output: the player is shown "Uses: N" and "Name: <specialty module file name>".
- Relies on the specialty module storing its level in a pref named `skill`; for specialty modules that use a different name the check always sees 0 and the offer is always made.
- `done` is set as soon as the event starts, so declining still uses up the day's encounter.
