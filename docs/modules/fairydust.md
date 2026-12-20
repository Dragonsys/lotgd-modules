# Fairy Dust

`classic-lotgd/fairydust.php` · **Category:** Lodge · **Version:** 1.0 · **Author:** Copied and pasted by Sneakabout, requested by the JCP
**Requires:** None

## Summary
Hunter's Lodge item: buy bottles of fairy dust for donation points plus a gem, then use them in the forest for the same random rewards as the Forest Fairy event, optionally with a small defense buff.

## What it does
- **Lodge:** "Fairy Dust (N points+1 gem)". Confirming costs `cost` points and 1 gem and adds a bottle (refused with a message if either is missing).
- **Forest:** while the player has a bottle, "Use a Bottle of Fairy Dust" appears. Using one:
  - if `buff` is on, applies "Fairy Dust" (+10% defense, 10 rounds);
  - then rolls 1-7 like the fairy: 1: +`fftoaward` forest fights; 2-3: +2 gems; 4-5: +`hptoaward` max HP (tracked in `extrahps`); 6-7: +1 specialty via `increment_specialty`.
- HP gained follows `carrydk` at DK recalculation, as in the `fairy` module.
- The points description page lists the item.

## Settings
| Setting | Description | Default |
|---|---|---|
| cost | How much does one bottle cost? (points) | 200 |
| buff | Does it give you a buff? | Yes |
| carrydk | Do max hitpoints gained carry across DKs? | Yes |
| hptoaward | How many HP are given? (1-5) | 1 |
| fftoaward | How many FFs are given? (1-5) | 1 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| fairydustbottles | How many bottles of Fairy Dust does the player have? | 0 |
| extrahps | How many extra hitpoints has the user gained? | (none) |

## Hooks
- `lodge` — adds the buy nav.
- `pointsdesc` — describes the item.
- `hprecalc` — adjusts max HP recalculation at dragon kill.
- `forest` — adds the "Use a Bottle" nav.

## Database & files
None.

## Notes
- The `usebottle` op does not itself check that the player has a bottle; it relies on the forest nav only appearing when they do.
- The `extrahps` pref has the same name as in `fairy` and `druid` but is stored separately per module.
