# Pit Of Doom?

`classic-lotgd/pitofdoom.php` · **Category:** Forest Specials · **Version:** 1.2.1 · **Author:** Peter Corcoran - Spell Check by Lee Thomas
**Requires:** None
**Source:** pitofdoom.zip from dragonprime-reborn.ca

## Summary
Forest event where the player falls into a spiked pit: usually they land on a corpse and may loot it, sometimes they die. One of the loot results hands out free donation (Lodge) points.

## What it does
- Event chance 100. Roll 1-15:
  - **4 or 15 (2 in 15): death.** Player dies, loses 5% experience and all gold; news.
  - **14:** just falls in; nothing else happens.
  - **Others (12 in 15):** lands on a corpse. Then 1-in-4 each: lose 10 HP; a poison buff (20-30 rounds, attack and defense multiplied by 0.20-0.30, survives new day); or nothing (2 in 4). Then five loot tries, each with a 1-in-10 chance, picking from:
    - 1-10 gems,
    - up to half the player's gold + 2,
    - potion: +30 HP,
    - scroll: +2 forest fights,
    - Lodge membership card: **+50 donation points**,
    - a magical coin (coins module pref), only if the coins module is active.
- "Get up and walk away" ends the event.

## Settings
None.

## Player preferences
None.

## Hooks
- Event hook `forest` (chance 100).

## Database & files
None.

## Notes
- **Balance:** the Lodge card adds 50 to `donation`, i.e. real donator points, from a common forest event.
- The poison debuff is very harsh: attack and defense drop to 20-30% (not "by" 20-30%), for 20-30 rounds, and it survives the new day.
- The loot index is picked with `e_rand(1,$len)` on a 0-based array: "gems" can never be chosen and the last roll position gives nothing.
- Losing 10 HP can bring the player to 0 or below without the death handling.
