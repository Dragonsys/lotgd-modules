# Improbable Railway - Collector

`improbable-island/modules/rail_collector.php` · **Category:** Improbable Rail · **Version:** 2010-06-06 · **Author:** Sylvia Li
**Requires:** None declared; needs improbablehousing, iitems and the `rail/` helper folder
**Source:** lotgd-archivist/Improbable-Island

## Summary
The card-collecting part of the Improbable Island Railway. Players who own a card case find old playing cards in certain player-built dwellings (and very rarely in the jungle); a hand of five or more cards is swapped for rail passes at the next new day. It depends entirely on Improbable Island's housing and item systems and on hard-coded dwelling IDs from the live game.

## What it does
- **Daily card luck:** each new day the player's `cardluck` (max cards findable that day) is rolled: 0 (5%), 1 (60%), 2 (25%), 3 (5%), 4 (5%), from the settings. Card-case owners get a hint message on 0 or 3+.
- **Finding cards:** when a player enters one of about 38 hard-coded dwelling rooms (house id/room id pairs in `rail/lib.php`), and they own a `cardcase` item, have not found a card in that room today and are under their card luck, they find a card with a location-specific message. Each card is random `railcard00`–`railcard49`, or a Joker (`railcard50`) with chance 1 in `jokerchance` (30) if they have no Joker yet.
- **Random events:** forest (chance 10) and travel (chance 5). With a card case the player may find a card (subject to the daily limit); without one they see a card but cannot keep it.
- **Cashing in at new day:** with 5 or more cards and no Joker, all cards are removed and the player gets regular `railpass` items: 1 plus one extra for every duplicate card. Hands containing the Joker are not cashed here; the stationmaster in `rail_ironhorse` swaps them for First Class passes instead.
- **Trading:** in the IItems trade screen, rail items are removed from the offer if the recipient has no card case.

## Settings
| Setting | Description | Default |
|---|---|---|
| cardluckchance0 | Chance (of 100) that card luck is 0 | 5 |
| cardluckchance1 | Chance that card luck is 1 (actually computed as 100 minus the others) | 60 |
| cardluckchance2 | Chance that card luck is 2 | 25 |
| cardluckchance3 | Chance that card luck is 3 | 5 |
| cardluckchance4 | Chance that card luck is 4 | 5 |
| jokerchance | One out of how many cards found is a Joker | 30 |
| findchance | One out of how many entries into a registered room finds a card (unused) | 5 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| cardluck | Player's card luck today (0–4) | 0 |
| cardstoday | Cards found today | 0 |
| wherefound | Serialized list of rooms where a card was found today | array() |

## Hooks
- `improbablehousing_interior` – card finding in registered dwelling rooms.
- `newday` – resets counters, rolls card luck, exchanges hands for rail passes.
- `iitems_tradables-top` – strips rail items from trades to players without a card case.
- Event hooks `forest` (return 10) and `travel` (return 5).

## Database & files
- Uses `modules/rail/lib.php` (shared rail helper: dwelling/station location tables, card and pass functions) and `modules/improbablehousing/lib/lib.php`. `rail/lib.php` in turn uses the item functions `has_item`, `give_item`, `delete_item`, `group_items` and `load_inventory` from Improbable Island's later core item system, which is not in this repo (the `modules/iitems/lib/lib.php` that is here only has the older `iitems_*` functions).
- Item definitions (`cardcase`, `railcard00`–`railcard50`, `railpass`, …) must exist in the IItems system; they are not created here.

## Notes
- Requires Improbable Island's improbablehousing (dwellings with `hid`/`rid` and the `improbablehousing_interior` hook) and iitems. The dwelling IDs are those of the live Improbable Island game; on any other server the list in `rail/lib.php` must be rewritten. Not practical on stock core.
- `findchance` is never used: every first visit to a registered room finds a card if the daily limit allows.
- If a hand has more than five cards, the extra cards only count as duplicates; distinct extras are lost when the hand is emptied (a code comment acknowledges this).
- The `travel` event text talks about "damp leaves under a bush" like the forest one.
