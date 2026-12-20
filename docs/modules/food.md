# Food Module for LoGD

`classic-lotgd/food.php` · **Category:** Lifestats · **Version:** 1.0 · **Author:** Shannon Brown
**Requires:** None
**Source:** mushrooms.zip from dragonprime-reborn.ca

## Summary
A hunger and thirst system: every new day the player starts thirsty (defense penalty) and slowly grows weaker unless they spend forest turns in a village "Picnic Area" to drink and eat. Eating regularly gives a permanent attack buff; neglect gives an attack penalty.

## What it does
- "Picnic Area" nav in the tavern section of the village set in `tuckerloc` (follows a village rename).
- **New day**: resets the daily flags, adds 0.66 to `weak` (only while it is below 2), applies a **Thirst** buff (defense x (100 - 2 x addpercent)%, i.e. -20% by default) and the health buff for the current `weak` value.
- **Fetch Water** (`turncost` turns, default 1): removes Thirst for the day.
- **Gather Soup Ingredients** (`turncost` turns): 10% chance to wrench a knee (-10% attack for 100 rounds, survives new day); otherwise collects ingredients.
- **Cook Ingredients** (`turncost` turns; needs water and ingredients): eats; `weak` -1.
- **Pick Fruit** (3 x `turncost` turns): eats without needing water or ingredients; `weak` -1.
- Only one meal per day. Health buffs (permanent until replaced), by `weak`:
  - below -1: "Excellent Health", attack x (100 + addpercent)/99
  - -1 to below 0: "Good Health", attack x (100 + addpercent/2)/99
  - 0 to below 1: "Health", no change
  - 1 to below 2: "Poor Health", attack -addpercent%
  - 2 or more: "Weakness", attack -2 x addpercent%

## Settings
| Setting | Description | Default |
|---|---|---|
| addpercent | Percent to add to attack after eating (1–25) | 10 |
| turncost | Number of turns required to eat (1–5) | 1 |
| tuckerloc | Where the picnic area appears | the default village name |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| eatentoday | Has player eaten today | 0 |
| drinktoday | Has player drunk today | 0 |
| ingred | Has player collected food today | 0 |
| weak | How weak the player is | 0 |

## Hooks
- `changesetting`: moves the picnic area when the village is renamed.
- `village`: Picnic Area nav.
- `newday`: weakness increase, Thirst buff, health buff.

## Database & files
None.

## Notes
- `weak` has no lower bound: eating every day (-1) outpaces the daily +0.66, so regular players drift deeper negative and keep "Excellent Health" permanently, even after skipping meals for a while.
- The buff formulas divide by 99 instead of 100, so "Excellent Health" is about +11.1% and "Good Health" about +6.1% at the default, slightly more than intended.
- "Pick Fruit" is offered when the player has at least `turncost` turns but costs three times that, so turns can go negative.
- "Fetch Water" and "Pick Fruit" share the hotkey F. Settings/prefs `droppercent` and `water` are read but do not exist.
- The Thirst buff is applied every new day even to players who never use the picnic area.
