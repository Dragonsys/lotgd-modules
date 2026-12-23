# Two Fighters

`classic-lotgd/twofighters.php` · **Category:** Forest Specials · **Version:** 1.1 · **Author:** DaFish (with help from FlashDragon)
**Requires:** alignment 1.7, dag 1.3
**Source:** twofighters.zip from dragonprime-reborn.ca

## Summary
A forest event where the player finds two men fighting, each claiming the other is a bandit. Helping the right one rewards gold, gems and alignment; helping the wrong one costs alignment and may put a bounty on the player.

## Resurrection compatibility
**Not planned for conversion.** A short forest event about picking which of two fighters to help adds little, so I'm not converting it.

## What it does
- Forest event, chance 100.
- The player can help the far-left or far-right fighter. Which link leads to the bandit and which to the traveller is randomised (the "obfuscator" stored in pref `rnd`), so the choice is a 50/50 guess.
- Players whose alignment is above the alignment module's `evilalign` setting also get **Wait awhile and see (1 turn)**: costs a turn and leads straight to the bandit fight.
- **Bandit fight** (bandit is one level above the player, 115% attack, 105% defence):
  - Win after attacking the bandit directly: gold = level x 35-50, 1-4 gems, +1 alignment, and 2-4% of current experience.
  - Lose: the player dies, loses all gold, up to 4 gems and 10% experience.
- **Traveller fight** (80% attack, 105% HP):
  - Win: +1.4-2.8% experience, then the real bandit attacks and the bandit fight starts. Winning that one gives no loot, only -1 alignment, or, if the player's level is at least dag's `bountylevel`, a bounty of level x 50-200 gold added to the dag `bounty` table.
  - Lose: -1 alignment, -1 turn, left at 1 HP (not killed).
- At levels below 4 both opponents are 10% weaker.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| status | Had the traveller been killed? | 0 |

`rnd` (which link is the bandit) is also stored as a pref, but it is declared at the top level of getmoduleinfo instead of under `prefs`.

## Hooks
- Event hook `forest` (chance 100).

## Database & files
Inserts rows into dag's `bounty` table when a bounty is placed.

## Notes
- `get_module_pref('bountylevel','dag')` reads a pref, but dag defines `bountylevel` as a setting, so this is normally 0 and any level qualifies for the bounty.
- The bounty counter is written to module name `dag/run`, which is not a real module.
- Choosing **Run** in a fight prints a message and resets `rnd`, but leaves `specialinc` and the stored enemy, so the event resumes on the next forest visit.
- The "Wait" text picks a random side to describe as the bandit, independent of the real assignment.
