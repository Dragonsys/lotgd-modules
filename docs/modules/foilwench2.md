# Foil Wench Part 2

`classic-lotgd/foilwench2.php` · **Category:** Forest Specials · **Version:** 1.01 · **Author:** DaveS, XChrisX; based on FoilWench
**Requires:** None
**Source:** foilwench2.zip from dragonprime-reborn.ca

## Summary
A variant of the core Foilwench forest event: for one gem, Foilwench refreshes the player's specialty uses for the day (instead of raising the specialty level). Limited to one encounter per day.

## What it does
- Forest event with chance `forest` (default 100); after it has triggered once in a day (`done`), its chance is 0 until the next new day.
- Players without a specialty are turned away by fairies and nothing happens.
- Otherwise Foilwench offers to show what is in her bucket for a gem:
  - **Give her a gem** (if the player has one): -1 gem, and the newday handler of every specialty module is run (with output suppressed), which restores the daily specialty uses. Logged in the debug log.
  - Without gems: she sends the player away.
  - **Don't give her a gem**: nothing happens.

## Settings
| Setting | Description | Default |
|---|---|---|
| forest | Chance to encounter in the forest (1–100) | 100 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| done | Has the event happened today | (empty) |

## Hooks
- Event hook `forest` (chance from `foilwench2_chance()`).
- `newday`: resets `done`.

## Database & files
None.

## Notes
- The refresh works by calling each specialty module's `_dohook("newday", ...)` directly and then restoring `$session` from a copy. Anything else those newday hooks do (besides setting prefs) is also run or undone, so results depend on which specialty modules are installed.
- Typo `$mostrecenmodule` means the original `$mostrecentmodule` is not restored after the loop.
- `done` is set as soon as the event starts, so declining still uses up the day's encounter.
