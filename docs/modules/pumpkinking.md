# The Pumpkin King in the Forest

`classic-lotgd/pumpkinking.php` · **Category:** Holidays|Halloween · **Version:** 1.0 · **Author:** Oliver Brendel, text by Gyururu
**Requires:** None declared (needs Shinobi Legends' inventory module)
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
A Halloween forest event where the "Pumpkin King" demands candy. Players who give candy items receive random Halloween-class items in return.

## Resurrection compatibility
**Not planned for conversion.** Only matters with the Inventory system (`inventory`), which is not converted.

## What it does
- **Forest event**: weight 100 for players who have not had it yet, 50 afterwards.
- **First meeting**: something holds a cane to your throat ("Trick or treat!"). Choices:
  - **Bribe with Gold / Bribe with Gems**: flavour only. He throws it out of the window and you escape. Nothing is actually taken.
  - **Give Candy** (only if the player owns the candy item): one random item of class "Halloween" is given and one candy removed.
  - **Run away**: lose 0–3 forest fights (no more than the player has).
- **Later meetings**: he sits on a pumpkin throne. The player can give 1 to N candies, where N is the number of candy items owned, and gets that many random Halloween items (`ORDER BY RAND() LIMIT n`), or leave. Without candy, the player runs away.

## Settings
| Setting | Description | Default |
|---|---|---|
| candy | Candy item id | 168 |

## Player preferences
Declared under the key `preferences` (not `prefs`), so it does not appear in the user editor:
| Preference | Description | Default |
|---|---|---|
| seen | Has the user had this one? | No |

## Hooks
- Event hook `forest`: 100 if `seen` is 0, otherwise 50.

## Database & files
- Reads Shinobi Legends' inventory tables `item` and `inventory`. Uses `modules/inventory/lib/itemhandler.php` (`add_item_by_id`, `remove_item_by_id`).
- The default candy id 168 and the "Halloween" item class are specific to Shinobi Legends' item table.

## Notes
- `seen` is never reset, so after the first meeting the player always gets the throne version.
- If fewer distinct Halloween items exist than candies given, the player gets fewer items but still loses all the candies given.
- Reads an unused setting `seen`.
