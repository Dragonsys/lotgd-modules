# Oli der Tanzbär (Oli the Dancing Bear)

`classic-lotgd/olibear.php` · **Category:** Forest Specials · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** None
**Source:** olibear.zip from dragonprime-reborn.ca

## Summary
A German-language forest event: a small circus woman asks the player to liven up her lazy dancing bear. Each attempt costs a forest fight and earns gold from the crowd, with random side effects on HP, charm, experience, turns and buffs.

## What it does
- Forest event, weight 100. Text is German (Latin-1 encoded); the bear's name is the `olibearname` setting.
- After stepping closer and agreeing to help (needs at least 1 turn), a coin flip decides the crowd size: a large crowd triples the gold earned for the rest of the encounter.
- While the player has turns they can repeatedly **poke** or **make the bear dance**, each costing 1 turn. Gold earned per success is crowd x random(2..`gold`) x level.
  - **Poke** (0-5): 0 nothing, hit by a can for up to HP/13 damage; 1 the bear roars: gold, news entry, "Gebrüll" debuff (attack and defense x0.8, 30 rounds) and the encounter ends; 2 gold, lose up to half of remaining turns; 3 gold, -1 to 3 charm; 4 gold; 5 +1 to 3 charm.
  - **Dance** (0-2): 0 +1 charm and gold; 1 the bear escapes and licks off `loss`% of experience (total tracked in `leck`); 2 double gold and "Hochgefühl" buff (attack and defense x1.2, 30 rounds, plus a minion).
- **Walk away** (any time): 1/3 +1 turn, 1/3 +1-100 gold, 1/3 nothing.

## Settings
| Setting | Description | Default |
|---|---|---|
| loss | Experience lost to the bear's licking (%, 1-20) | 3 |
| gold | Base gold per level (10-100) | 20 |
| olibearname | Name of the bear (colors allowed; should be male for the text) | Oli |
| leck | Total experience licked away (view only) | |

## Player preferences
None.

## Hooks
- Event hook `forest`, chance 100.

## Database & files
None.

## Notes
- Helper functions `oli_addgold()` and `oli_nav()` are not prefixed with the module name and could clash with other code.
- Some branches `break` before adding navs or clearing `specialinc`; core forest.php then returns the player to the forest.
- The crowd multiplier is carried in the `mode` query value (protected by forced navigation).
- Buff names embed the bear name directly, so they are not translation-ready (noted in the source).
