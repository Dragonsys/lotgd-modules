# Proving Grounds

`improbable-island/modules/proveyourself.php` · **Category:** Improbable · **Version:** 2010-08-31 · **Author:** Dan Hall
**Requires:** None
**Source:** lotgd-archivist/Improbable-Island

## Summary
The "Nightmare Court" in Pleasantville: a once-per-visit endurance fight against an unkillable Nightmare, scored by how much damage the player deals before falling. Scores go on a Hall of Fame list. Mostly stock code, but the Nightmare's behaviour comes from an Improbable Island AI script file that is not included.

## What it does
- In the village whose location is `Pleasantville`, a "Nightmare Court" link appears under the fight nav section.
- To enter, the player must have at least 1 gem (a "Cigarette") and full hitpoints. Entering costs 1 gem.
- The player fights "Nightmare", a level-1 creature with 1,000,000,000,000 hitpoints (hidden), attack and defence 1, no gold or experience. Running is not allowed.
- When the player is beaten, their hitpoints are restored to full (no death) and their score is the damage they dealt. If it beats their `highscore`, the new record is saved.
- The Hall of Fame gets a "Nightmare Enthusiasts" link listing the top 200 high scores.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| highscore | Player's best damage score | 0 |
| playedtoday | Player has played today | 0 |

## Hooks
- `village` (conditional, only when location is `Pleasantville`) – adds the Nightmare Court link.
- `footer-hof` – adds the "Nightmare Enthusiasts" ranking link.

## Database & files
No tables of its own; the HoF reads `module_userprefs` joined with `accounts`. The creature uses `creatureaiscript` = `require("ai/nightmare.php");`; that file is part of Improbable Island and is not in this repo.

## Notes
- `playedtoday` is checked but never set or reset, so the only limit on replays is the gem cost and needing full hitpoints.
- Without `ai/nightmare.php` the fight would fail or the Nightmare would be a harmless attack-1 punching bag. On a stock server you need to supply an AI script or remove that line, and change the `Pleasantville` location check.
- The score is passed to the end page in the query string (`op=end&points=…`); forced navigation means players cannot edit it, but the module relies on that rather than storing the score server-side. On a "victory" (not normally possible) `$points` is undefined.
- The hook condition is a code string evaluated by core (`module_addhook` with a condition), which works on stock 1.1.x.
