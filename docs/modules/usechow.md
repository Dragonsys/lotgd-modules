# Use Chow

`classic-lotgd/usechow.php` · **Category:** PQcomp · **Version:** 1.53 · **Author:** Lonny Luberts (0.9.8 conversion by Frederic Hutow, contributions by mprowler)
**Requires:** None
**Source:** chow98.zip from dragonprime-reborn.ca

## Summary
Adds hunger and a small food pack. Players get hungrier each day and each fight, eat food from their pack by clicking icons in the stat bar, buy meals at Draco's Diner, and occasionally find food in the forest. Starving players lose hit points during fights.

## Resurrection compatibility
**Not planned for conversion.** Hunger, a food pack and a diner make players tend to meals every day, and I'm leaving the hunger and hygiene modules out together.

## What it does
- **Hunger:** +`newday` (10) each new day and +`battle` (1) after each won or lost fight. Shown as a percentage bar in the stat panel (100% at hunger 160).
  - Above 160: "You are very Hungry!" on every combat round.
  - Above 200: "You are starving to death!" and the player's HP is multiplied by 0.95 on every combat round.
- **Food pack:** up to 6 slots, stored as a digit string in pref `chow` (start and after each dragon kill: `12367` = bread, pork chop, ham steak, milk, water; digits 1-7 follow the table below, 0 is an empty slot). The stat panel shows clickable icons; clicking one eats it (`op=eat`) and lowers hunger. Icons are not clickable during a fight, while dead, on newday/bio/dragon pages or on other runmodule pages.
- **Forest and travel event** (chance 100 in the forest, 25 while travelling): if the pack has fewer than 5 items, the player finds a random food item. If the pack is fuller, the event silently redirects back to the search.
- **Draco's Diner** (nav under the village tavern heading in every village). Prices are base + 2 x dragon kills. Each item can be eaten there or taken to go (if the pack has room):

| Item | Base price | Hunger when eaten at diner | Hunger when eaten from pack | Bladder |
|---|---|---|---|---|
| Bread | 15 | -20 | -15 | +1 |
| Pork chop | 25 | -30 | -22 | +2 |
| Ham steak | 45 | -40 | -30 | +2 |
| Steak | 65 | -50 | -43 | +3 |
| Whole chicken | 100 | -60 | -50 | +3 |
| Milk | 15 (14 charged) | -16 | -12 | +4 |
| Water | 5 (4 charged) | -8 | -6 | +4 |

- Eating is refused once hunger is at -10 or lower ("way too full").
- If the bladder module is active, eating adds to its `bladder` pref.
- Install: copy the icons from `modules/usechow/images/` (bread, pork, ham, steak, chicken, milk, water, breadclear, potionclear GIFs) into the game's `images/` folder.

## Settings
| Setting | Description | Default |
|---|---|---|
| newday | Hunger increase on new day | 10 |
| battle | Hunger increase per battle | 1 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| chow | Food pack contents (digit per slot) | 12367 |
| hunger | Hunger level | 0 |
| restrict | Restrict chow use on current page | 0 |
| restorepage | Page to return to after eating | (view only) |

## Hooks
- `charstats`: hunger bar and food icons.
- `dragonkill`: resets pack and hunger.
- `newday`: adds hunger.
- `village`: Draco's Diner nav.
- `everyhit`: hunger warnings and starvation damage.
- `battle-victory`, `battle-defeat`: add hunger.
- Event hooks `forest` (100) and `travel` (25).
- Provides the `usechow` hook on the diner page (used by usechow_bathroom).

## Database & files
No tables. Images in `modules/usechow/images/`. Adds a credit link to pqcomp.com on the eat page.

## Notes
- Interacts with potions (sets its `restrict` pref), bladder, worldmapen (return page) and voodoopriestess (Curse of Hunger).
- Food costs are taken on the "Here"/"To Go" step without rechecking gold; it relies on the menu only listing affordable items.
- The return-page logic reads `$_SERVER['argv']`, which depends on PHP's `register_argc_argv`.
- The forest event with a full pack redirects to `forest.php?op=search`, using up a forest search page without spending a turn.
