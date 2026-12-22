# Money Tree

`classic-lotgd/moneytree.php` · **Category:** Forest Specials · **Version:** 0.77 · **Author:** ThriceBornPhoenix
**Requires:** None
**Source:** moneytree0.zip from dragonprime-reborn.ca

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so I'm not planning to convert it. Losing to the slavers leaves the player alive (1 hitpoint, gold and charm taken), but Resurrection's forest fights always kill on a loss. The ambush is a fight inside the event, and Resurrection runs no fight inside a random event (`resurrection_forest_forms()` refuses while `specialinc` is set). A converted event would have to hand its fight to the forest as an ordinary forest fight, and the forest's defeat (`forestdefeat()`) always kills the player and takes all gold on hand and some experience, with no hook able to stop it. The original's defeat instead sets hitpoints to 1, takes all gold and 2 charm and sends the player on alive, which the forest cannot do.

## Summary
A forest event with a tree of "golden leaves": low-level players usually get some gold, higher-level players are more likely to be ambushed by slavers.

## What it does
Forest special event (chance 80). The player can **Investigate** or **Run away**.
- Investigate: the chance of an ambush is (level - 5) x 10 percent, so players at level 5 or below are always safe.
  - Safe: gain (level x 3 to level x 15) + 25 gold.
  - Ambush: a fight against "Slavers" (level +0–1, attack +1, defense equal, 1.1 x max HP, they strike first).
    - Win: +1 gem, +10 hitpoints, news.
    - Lose: hitpoints set to 1, all gold lost, -2 charm, news. The player does not die.
- Run away: nothing happens.

## Settings
None.

## Player preferences
None.

## Hooks
- Event hook `forest` – chance 80.

## Database & files
None.

## Notes
- The "Return to the forest" navs are written as `addnav("Return to the forest" . $link)`, which creates a nav heading rather than a link; the core forest page then falls back to its normal navigation, so this works but looks odd.
- Charm can go negative on defeat.
- Calls `page_header()` inside the event, which is unusual for forest specials.
