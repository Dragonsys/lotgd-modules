# Staggering Warrior

`classic-lotgd/staggeringwarrior.php` · **Category:** Forest Specials · **Version:** 1.0 · **Author:** Eth
**Requires:** None
**Source:** staggeringwarrior.zip from dragonprime-reborn.ca

## Summary
A forest event in which a struggling figure turns out to be a reanimated skeleton. It may collapse and leave loot, attack the player, or be a prank by another player.

## What it does
- Forest event with chance `spookchance` (default 50), unless the player has already completed it this day (or this dragon kill, per `spookencounter`).
- **Help Warrior** then **Draw Closer** (or **Leave Instead** at either step, which ends the event without marking it seen). On drawing closer, a roll of 1–10:
  - 1–4 **Attack:** choose **Fight** or **Try to Escape** (1 in 3 to escape, costing 1 forest turn; otherwise forced to fight). The Undead Warrior has the player's level, attack, defence and max HP; running is impossible.
    - Win: level x45 gold, 1–3 gems, level x23 experience; news.
    - Lose: death and half of gold on hand lost; news.
  - 5–8 **Collapse:** 50% chance of loot – level x35 gold, with a 1 in 4 chance of also a gem.
  - 9–10 **Prank:** a random other living player is named as having rigged the skeleton with wires; a news line says that player played a joke on the victim.
- The "seen" flag resets at new day or on dragon kill, depending on `spookencounter`.

## Settings
| Setting | Description | Default |
|---|---|---|
| spookchance | Chance of encountering the warrior | 50 |
| spookencounter | Encounter once per day (0) or once per dragon kill (1) | none (acts as per day) |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| seenspook | Encountered warrior yet | 0 |

## Hooks
- Event hook `forest` – chance `spookchance`, 0 if already seen.
- `newday` – resets `seenspook` when set to per-day.
- `dragonkill` – resets `seenspook` when set to per-DK.

## Database & files
Reads a random account from `accounts` for the prank outcome. `modules/staggeringwarrior/readme.txt` only says to drop the file into modules and activate it.

## Notes
- The prank outcome puts another real player's name in the news without their involvement.
- Leaving does not mark the event as seen, so it can recur the same day.
- `case forest:` uses a bare constant name, which is a fatal error on PHP 8.
