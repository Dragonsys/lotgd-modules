# Door Arena

`classic-lotgd/doorarena.php` · **Category:** Forest · **Version:** 1.1 · **Author:** Horlix
**Requires:** None
**Source:** doorarena0.zip from dragonprime-reborn.ca

## Summary
A forest gold sink for high-level players: pay a fee to fight a shapeshifter copy of yourself behind one of three doors, winning gems if you survive.

## What it does
- "The Door Arena" nav in the forest for players at or above `minlevel` (10).
- Entry costs `cost` × level gold (500 per level), up to `dailyuses` (1) times per day.
- After paying, the player picks a door or exits (refund of 25–50% of the fee):
  - **Door #1**: a shapeshifter with the player's level, weapon, attack, defence and max HP. Win: `reward1` gems (1).
  - **Door #2**: as above, plus a "Stolen Skills" effect that damages the player for up to level × 2 / 5 per round for 14 rounds. Win: `reward2` gems (2).
  - **Door #3**: as door 2 (up to level × 3 / 5 per round, 21 rounds), and the player's buffs and specialty skills are suspended. Win: `reward3` gems (3).
- No fleeing. A win at 0 HP leaves the player at 1 HP. A loss kills the player and takes all gold, with a news line.

## Settings
| Setting | Description | Default |
|---|---|---|
| cost | Cost per level to use the Door Arena | 500 |
| minlevel | Minimum level to use the Door Arena (1–15) | 10 |
| reward1 | Gems won for Door #1 | 1 |
| reward2 | Gems won for Door #2 | 2 |
| reward3 | Gems won for Door #3 | 3 |
| doorwoman | Name of the woman who takes their money | George |
| difficulty | Value to adjust the shapeshifter's attack/defence by (−3 to +5) | 0 |
| dailyuses | Times per day a player can use the arena | 1 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| useddoorarena | Times the player has used the arena today | 0 |
| currentdoor | Door currently being fought | 0 |

## Hooks
- `forest` – arena nav.
- `newday` – resets daily uses.

## Database & files
None.

## Notes
- `difficulty` is read with `get_module_pref()` instead of `get_module_setting()`, so the setting has no effect.
- The shapeshifter's name variable is undefined in the fight, so the creature is just called "Shapeshifter".
- The defeat text says "You lose 10% of your experience" but no experience is taken.
- The `doorwoman` setting definition lacks a type (`Name...|George`).
- `doorarena_install()` does not return `true`, unlike other modules.
- After a win the player is sent to the village rather than back to the forest.
