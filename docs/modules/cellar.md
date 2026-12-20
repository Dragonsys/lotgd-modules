# Inn Cellar

`classic-lotgd/cellar.php` · **Category:** Inn · **Version:** 1.4 · **Author:** Spider
**Requires:** None
**Source:** cellar.zip from dragonprime-reborn.ca

## Summary
Adds an explorable cellar to the inn with a daily number of "cellar moves". Each move can trigger a random event, and other modules can register their own cellar events.

## What it does
- Inn: "Explore the Cellar" under Things to do.
- Each search uses one of the player's daily cellar moves (`cellarmoves`, default 15). With `specialchance`% (default 75) a cellar event runs; otherwise "you find nothing of interest".
- The module registers its own cellar event (weight 100), which rolls 1–9:
  1. Drop gold: lose about 20 × level gold (±10%), not below 0.
  2. Find gold: gain about 20 × level gold.
  3. Trip: lose half of current hitpoints.
  4. / 6. Help an old man: +1 charm.
  5. Old man hits you: -1 charm (not below 0).
  7. Old man gives you a gem.
  8. Help an old man: nothing.
  9. Pickpocket: lose 1 gem, or about 50 × level gold if you have no gems.
- When moves run out the player is too scared to continue until the next day.

## Settings
| Setting | Description | Default |
|---|---|---|
| specialchance | Chance for an event in the cellar (%) | 75 |
| cellarmoves | Cellar moves per day | 15 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| moves | Cellar moves left today | 15 |

## Hooks
- `inn`: cellar nav.
- `newday`: resets moves.
- Event hook `cellar` (chance 100): its own events.
- Provides the event type `cellar` for other modules (`module_addeventhook("cellar", ...)`).

## Database & files
None.

## Notes
- Overall the built-in events are roughly balanced (two gold-for-gold rolls, net positive charm), so 15 moves a day is a modest source of gold, charm and gems.
- Calls `addcommentary()` but shows no commentary.
