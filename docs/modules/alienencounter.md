# Alien Encounter

`classic-lotgd/alienencounter.php` · **Category:** Forest Events · **Version:** 1.0 · **Author:** Eth
**Requires:** None
**Source:** alienencounter.zip from dragonprime-reborn.ca

## Summary
A comic forest event: two small green aliens beam down. Greeting them can give a gem, nothing, death, or an abduction. Once per day.

## What it does
- Forest event with chance `alienchance` (default 25), not again the same day once the player has greeted them.
- **Um...Hi?** (roll 1–10):
  - 1–4: they leave; 1 in 3 chance of +1 gem.
  - 5–7: they chatter and leave.
  - 8–9: zapped. The player dies (HP 0) and a news line is posted.
  - 10: abducted. On "Uh Oh..." the player loses 1 forest fight and a news line is posted.
- **Run Away!**: 1 in 3 chance of dropping a gem (if any).

## Settings
| Setting | Description | Default |
|---|---|---|
| alienchance | Raw chance of encountering aliens (0–100) | 25 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| alienencounter | Met the aliens today | 0 |

## Hooks
- `newday`: resets the daily flag.
- Event hook `forest`: chance from `alienencounter_test()`.

## Database & files
None.

## Notes
- `switch ($type) { case forest: ...` uses a bare word instead of the string `"forest"`. PHP 7 only warns, but on PHP 8 this is an undefined-constant fatal error, so the event cannot run.
- The abduction can take turns below 0.
- Reads the `petshop` module's `haspet` pref but never uses it.
