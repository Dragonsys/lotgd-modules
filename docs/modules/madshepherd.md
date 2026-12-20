# Mad Shepherd

`classic-lotgd/madshepherd.php` · **Category:** Forest Specials · **Version:** 1.1 · **Author:** Nevhiliel aka Harthas
**Requires:** None
**Source:** madshepherd0.zip from dragonprime-reborn.ca

## Summary
A forest event where looking at a stray sheep provokes a fight with its shepherd. Winning gives experience plus a choice of gold, gems, or a chest with a weapon or armor; the chest option is broken in this version.

## What it does
- Forest event with chance 60; no daily limit.
- The player can **Take a look** at the sheep or **Leave**. Taking a look forces a fight with the Mad Shepherd: level 13, 1.5x the player's max HP, 1.1x their attack, 0.9x their defense. Running is not offered.
- **Win:** experience +10% (minimum 50), news entry, then pick one:
  - **Take the gold:** `goldmin`–`goldmax` gold.
  - **Take the gems:** `gemsmin`–`gemsmax` gems.
  - **Open the chest:** shows a random item, either "A Shepherd's Cloak" (armor) or "A Shepherd's Hook" (weapon), value 13000, power 17, with "Take it" and "Leave it".
- **Lose:** dies, loses all gold on hand and 15% experience, news entry.

## Settings
| Setting | Description | Default |
|---|---|---|
| goldmin | Minimum gold gained at victory | 5000 |
| goldmax | Maximum gold gained at victory | 15000 |
| gemsmin | Minimum gems gained at victory | 2 |
| gemsmax | Maximum gems gained at victory | 5 |

## Player preferences
None.

## Hooks
- Event hook `forest` – chance 60.

## Database & files
None.

## Notes
- The chest is broken: "Take it" links to `$link.'?op=takethingy...'` but the event link already ends in `?` (`forest.php?`), so the URL becomes `forest.php??op=...` and `op` is not read. Clicking it restarts the event from the beginning while `specialinc` is still set, which lets the player take a look, fight again and pick another reward. "Leave it" has an empty link and is not clickable. So the chest is effectively an extra fight-and-reward loop rather than an item.
- If `takethingy` did run, item 0 (cloak) would replace armor and item 1 (hook) would replace the weapon, adjusting attack/defense; `thingy` comes from the query string but forced navigation keeps it to the offered values.
- Rewards are generous (5000–15000 gold by default) and there is no once-per-day limit.
