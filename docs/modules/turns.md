# Carry over turns

`classic-lotgd/turns.php` · **Category:** General · **Version:** 1.3.0 · **Author:** kickme
**Requires:** None
**Source:** turns.zip from dragonprime-reborn.ca

## Summary
Unused forest fights carry over to the next game day, up to a configurable limit.

## What it does
- Just before a new day (`newday-intercept`) the player's remaining forest fights are saved.
- On the new day they are added to the fresh allotment, with a message "You gain X forest fights due to not using them yesterday!".
- Two modes (`max`):
  - **Carried over** (0): at most `amount` (default 200) fights are carried over.
  - **Total** (1): the total after carry-over is capped at `amount`; the module does nothing if `amount` is not above the core forest-fights-per-day setting.

## Settings
| Setting | Description | Default |
|---|---|---|
| max | What the limit applies to: 0 carried-over amount, 1 total turns | 0 |
| amount | Maximum turns allowed | 200 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| turns | Turns saved for carry-over (should be zero between days) | 0 |

## Hooks
- `newday-intercept` – saves remaining turns.
- `newday` (priority 1) – adds the carried turns.

## Database & files
None.

## Notes
- With the default 200 carry-over, players who skip playing can bank a very large number of forest fights; set `amount` low or use "Total" mode.
- In "Total" mode the hook returns before updating `$args['turnstoday']`, so the new-day summary may show the pre-carry-over figure.
- Negative remaining turns (from other modules' penalties) are carried over as a deduction.
