# Creature Item Drop

`classic-lotgd/creaturedrop.php` · **Category:** Inventory · **Version:** 1.2 · **Author:** Iori, tips from XChrisX
**Requires:** inventory (Inventory Basic System, by XChrisX)
**Source:** creaturedrop1.2.zip from dragonprime-reborn.ca

## Summary
Lets each creature drop one inventory item with a set chance when defeated. Needs XChrisX's inventory system.

## What it does
- In the creature editor each creature gets an item, a drop chance and a minimum dragon-kill count.
- After a victory in a `forest` or `travel` battle, if the player has at least `dk` dragon kills and a 1–100 roll is within `chance`, the item is added to the player's inventory with the message "Searching the lifeless body of X you find a Y."
- If the inventory refuses the item (`add_item` fails, e.g. full), nothing is shown.

## Settings
None.

## Player preferences
None. Creature preferences (`prefs-creatures`):

| Preference | Description | Default |
|---|---|---|
| drop | Which item this creature can drop | (none) |
| chance | Percentage chance the item is dropped on victory (0–100) | 0 |
| dk | Dragon kills needed before this creature drops the item | 0 |

## Hooks
- `battle-victory` – rolls the drop and calls `add_item`.

## Database & files
Uses the inventory module's `lib/itemhandler.php` (`add_item`, `get_item_by_id`). No tables of its own.

## Notes
- Victories of other battle types (graveyard, PvP, module fights with other types) never drop items.
