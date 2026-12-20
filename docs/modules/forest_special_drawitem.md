# Forest Special - Draw Item

`classic-lotgd/forest_special_drawitem.php` · **Category:** Forest Specials · **Version:** 1.0 · **Author:** OpenAI Assistant
**Requires:** None declared (needs the inventory module)
**Source:** NB-Core/modules (general)

## Summary
On some days a magic deck of cards appears in the forest and lets the player draw a random inventory item, with weighted Common/Uncommon/Rare item categories. The author line says it was AI-generated, and as shipped the draw itself fails on a normal install (see Notes).

## Resurrection compatibility
**Not planned for conversion.** Only matters with the Inventory system (`inventory`), which is not converted.

## What it does
- **New day:** with `daily_chance`% (default 25) the deck is available to the player that day; the draw counter and offer flag are reset.
- **Forest:** on each forest page (when no other special event is running) where the deck is available, there is a `forest_chance`% (default 20) roll; once it succeeds an "Investigate the Deck" link appears and stays until used. It is a nav link, not a real forest event.
- **Deck page:** "Draw a Card" or "Back Away" (the deck vanishes until the next successful forest roll).
- **Draw:** picks a rarity bucket by weight (Common 60, Uncommon 30, Rare 10, buckets with no categories configured are skipped), then a random item from that bucket's item categories via the inventory module's `get_random_item()` (which also applies each item's `findchance`), and adds it to the player's inventory. Counts as one draw; at `max_draws` (default 1) the deck is gone for the day.
- If no categories are configured, or no item is found, the player gets a message and nothing.

## Settings
| Setting | Description | Default |
|---|---|---|
| daily_chance | Chance (%) that the deck appears on a new day | 25 |
| forest_chance | Chance (%) per forest visit to discover the deck when it is available | 20 |
| max_draws | Draws allowed each day when the deck appears (0 = unlimited) | 1 |
| rarity_common_weight | Weight for the Common bucket | 60 |
| rarity_uncommon_weight | Weight for the Uncommon bucket | 30 |
| rarity_rare_weight | Weight for the Rare bucket | 10 |
| rarity_common_categories | Common item categories (semicolon separated) | (empty) |
| rarity_uncommon_categories | Uncommon item categories (semicolon separated) | (empty) |
| rarity_rare_categories | Rare item categories (semicolon separated) | (empty) |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| available_today | Is the deck available to this player today? | 0 |
| draws_used | Draws used today | 0 |
| offer_ready | Has the deck presented itself? | 0 |

## Hooks
- `newday`: daily availability roll and reset.
- `forest`: discovery roll and "Investigate the Deck" link.

## Database & files
No own tables. Uses the inventory module's `item` table through `modules/inventory/lib/itemhandler.php`. Calls the `findloot-categories` hook so other modules can change the category list.

## Notes
- **Broken include:** the draw does `require_once("inventory/lib/itemhandler.php")`, which is relative to the game root, not `modules/`. On a standard install this is a fatal error when the player draws; it should be `modules/inventory/lib/itemhandler.php`. The inventory dependency is also not declared in `requires`.
- Nothing works until an admin fills in at least one category list; all three are empty by default.
- Category names are put into SQL by `get_random_item()` without escaping; a category name containing a quote breaks the query (admin-set data only).
- Since the forest roll happens on every forest page load, the effective chance per day is much higher than 20%.
