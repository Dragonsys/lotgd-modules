# Improbable Stuff Gifting

`improbable-island/modules/improbablestuffgifting.php` · **Category:** Improbable · **Version:** 2009-02-07 · **Author:** Dan Hall
**Requires:** None declared (needs improbablestuff)
**Source:** lotgd-archivist/Improbable-Island

## Summary
The Gift Exchange in Kittania: players send their improbablestuff consumables to another player, who receives them anonymously in a gift box at their next new day. Needs the improbablestuff module (whose item counts it moves); otherwise uses only stock features.

## What it does
- **Village nav** "The Gift Exchange" (market section), only when the player is in the town Kittania.
- The player searches for a recipient by name (fuzzy `LIKE` search, locked accounts excluded, accounts with the same `uniqueid` cookie as the player excluded).
- After choosing a recipient, "Give a ..." navs appear for each improbablestuff item the player has; each click takes 1 from the player and queues 1 for the recipient, and counts towards `giftsgiven`.
- At the recipient's next new day, all queued items are added to their improbablestuff counts with a "Something Lovely!" message, and the queue is cleared.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| item1 – item13 | Small Medkits, Large Medkits, Energy Drinks, Nicotine Gum, Power Pills, One-Shot Teleporters, BANG/WHOOMPH/ZAP Grenades, Monster Repellent Sprays, Ration Packs, Improbability Bombs, Kitten Cards waiting to be delivered | 0 |
| msg | Message to be directed to the player (unused) | (empty) |
| giftsgiven | Total gifts given by this player | 0 |

## Hooks
- `village` – Gift Exchange nav in Kittania.
- `newday` – delivers queued gifts.

## Database & files
No tables. Reads `accounts` for the name search.

## Notes
- **Small Medkits are destroyed, not gifted:** giving one decrements the recipient's `item1` queue (`-1`) instead of incrementing it, so the giver loses the item and the recipient's queue goes negative.
- **Kitten Card duplication:** the new-day loops run `item0`..`item12`, so `item13` (Kitten Cards) is neither counted nor cleared. Kitten Cards are only delivered when some other gift arrives, and then they are delivered again every time later gifts arrive.
- The give action does not re-check that the giver still has the item; it relies on the nav only being shown when the count is above 0.
- `msg` is declared but never used (the "tell them who it's from" text points to a feature that is not implemented here).
