# Ramius' Crystals

`classic-lotgd/ramcry.php` · **Category:** Graveyard · **Version:** 1.01 · **Author:** Chris Vorndran
**Requires:** None (uses the `ramiusfavors` hook from the graveyard)
**Source:** ramcry.zip from dragonprime-reborn.ca

## Summary
A gem-for-favour exchange: players give Ramius a gem and receive a random amount of favour, a limited number of times per day. It appears in Ramius' favour menu in the graveyard and can optionally also be placed in a living village.

## What it does
- **Where:** "Ramius' Crystals" under "Ramius Favors" in the graveyard's favour menu; if `living` is on, also in the market section of the village set in `where`.
- Players with no gems are turned away. Players who have already traded `max` times today (default 3) are ignored by Ramius.
- **Give Gem:** −1 gem, + random favour between the two numbers in `range` (default 5–20). Logged with `debuglog`. If `take` is on, it also costs `amnt` forest fights (alive) or grave fights (dead).
- **Don't Give Gem:** nothing happens.
- Leave returns to the village (alive) or the Mausoleum (dead).
- The daily counter resets every new day. If the village named in `where` is renamed, the setting follows it.

## Settings
| Setting | Description | Default |
|---|---|---|
| take | Take torments/turns in exchange for favour? | 0 |
| amnt | How many torments/turns (if the above is on) | 1 |
| max | How many gems can be given daily | 3 |
| range | Favour range, written as `x-x` | 5-20 |
| living | Does this shop exist in the living realm? | 0 |
| where | If yes, which village | main village name |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| times | Times used today | 0 |

## Hooks
- `ramiusfavors` — graveyard favour menu link.
- `village` — optional living-realm link.
- `newday` — resets `times`.
- `changesetting` — follows village renames.

## Database & files
None.

## Notes
- The gem count and daily limit are checked on the entry page only; the exchange step does not check them again and relies on the game's forced navigation.
- With `take` on, turns or grave fights can go negative.
