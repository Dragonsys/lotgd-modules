# Mini Bosses

`classic-lotgd/miniboss.php` · **Category:** Forest · **Version:** 5.03 · **Author:** DaveS
**Requires:** None (uses the cities module's `homecity` pref if present)
**Source:** miniboss0.zip from dragonprime-reborn.ca

## Summary
Once per dragon kill, players reaching a set level must defeat a "mini boss" before they can keep training or fight the Green Dragon. The boss type and colour change with the player's dragon-kill count.

## What it does
- At level `level` (default 10) or above, until the boss is beaten:
  - The forest shows "Seek the <colour> <monster>" and the Green Dragon link is hidden.
  - In the village, training (`train.php`) is blocked below level 15 and, in the player's home city, "Bluspring's Warrior Training" explains that the boss must be killed first.
  - If the player already has enough experience for the next level, every village visit redirects to a forced fight with the boss.
- Boss type: monster `1` for 0–10 DKs, then one step per 10 DKs up to monster 10 (Werewolf, Centaur, Unicorn, Cyclops, Golem, Troll, Giant, Vampire, Titan, Flying Drake by default). The colour prefix (Fire, Orange, ... Death) follows the last digit of the DK count.
- Boss stats: level +1; attack, defense and current hitpoints of the player times the `att`/`def`/`hp` multipliers for that boss.
- Win: news, experience gain of level x (7–10) + 4 x DKs, flag set until next dragon kill.
- Loss: death, all gold lost, `exp<N>` percent of experience lost, news; the flag is set to "Lost" and cleared at the next new day.

## Settings
| Setting | Description | Default |
|---|---|---|
| level | Level at which the player encounters the mini boss | 10 |
| monster1 / weapon1 | 1st boss name / weapon | Werewolf / his Deadly Claws |
| monster2 / weapon2 | 2nd | Centaur / his Crushing Hooves |
| monster3 / weapon3 | 3rd | Unicorn / her Unicorn Horn |
| monster4 / weapon4 | 4th | Cyclops / a Huge Boulder |
| monster5 / weapon5 | 5th | Golem / its Deadly Fists |
| monster6 / weapon6 | 6th | Troll / her Fetid Claws |
| monster7 / weapon7 | 7th | Giant / a Huge Boulder |
| monster8 / weapon8 | 8th | Vampire / his Piercing Fangs |
| monster9 / weapon9 | 9th | Titan / Huge Sword |
| monster10 / weapon10 | 10th | Flying Drake / Flaming Breath |
| exp1–exp10 | Percent experience lost if defeated | 6, 7, 8, ... 15 |
| hp1–hp10 | Hitpoint multiplier | 1.0, 1.1, 1.2, 1.2, 1.3, 1.4, 1.3, 1.4, 1.3, 1.4 |
| att1–att10 | Attack multiplier | 1.0, 1.1, 1.1, 1.2, 1.0, .9, 1.3, 1.4, 1.5, 1.4 |
| def1–def10 | Defense multiplier | 1.0, 1.1, 1.1, 1.2, 1.3, 1.2, 1.3, 1.1, 1.1, 1.4 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| miniboss | Defeated the mini boss this DK (No / Yes / Lost) | 0 |

## Hooks
- `forest` – boss link; hides the dragon.
- `village` – forced-fight redirect, blocks training, training-hall notice.
- `newday` – clears a "Lost" result.
- `dragonkill` – resets the flag.

## Database & files
No tables. Run code in `modules/miniboss/miniboss.php`.

## Notes
- After losing, the flag is "Lost" (2) for the rest of that game day, and none of the blocks apply while it is 2, so the player can train or seek the dragon until the next new day.
- Boss hitpoints are based on the player's current, not maximum, hitpoints, so an injured player meets a weaker boss.
- The 5th boss's label says "6th MiniBoss".
- A wrong `$prefix` index is impossible (0–9), but with 0 DKs the colour is always "Fire".
