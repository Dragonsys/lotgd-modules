# The Bazaar

`classic-lotgd/bazaar.php` · **Category:** Bazaar · **Version:** 0.9.3 · **Author:** Derek
**Requires:** None
**Source:** BazaarPack0.zip from dragonprime-reborn.ca

## Summary
A player-run market: each player can open a named stall in a village and sell goods to other players for gold. The Bazaar itself only provides the stalls; what can be sold comes from "shelf" modules in the same pack (gems, favor, alternate currencies, profession materials, witch-garden ingredients, inventory items). Has serious duplication exploits; see Notes.

## Resurrection compatibility
**Not planned for conversion.** A large player-market system that its seven shelf modules build on, and its quantity and price fields can be abused with negative numbers. I'm leaving the whole set out.

## What it does
- **Village nav** (market section): "The Bazaar", in every village.
- **Peruse**: lists open stalls in the current village (not the player's own). Opening a stall shows the shelves that shelf modules add; a shelf lists items with buy links. On purchase the seller's gold goes into a `revenue` pref and the seller gets a system mail (if `user_mail` is on).
- **Set up your stall**: name the shop (free text), open it in the current village, move it to the current village, close it, and add or remove items on each shelf. Adding asks for a price in gold and a quantity; the item is taken from the player and held by the stall.
- Any visit to a Bazaar page first pays out uncollected `revenue`.
- **Shelf API** (for other modules): hooks `bazaar-shop` (args `id`, `nav`) and `bazaar-create` (args `addtext`, `removetext`, `navadd`, `navremove`), and the shelf module must define `<shelf>_shop`, `_buy`, `_add`, `_addform`, `_remove`, `_removeform`, `_checkadd`, `_checkremove`. The shelf name comes from the URL and is loaded with `require_once($shelf.".php")`.

## Settings
| Setting | Description | Default |
|---|---|---|
| enabled | Are Bazaars enabled? | 1 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| name | Name of this player's shop | (empty) |
| revenue | Gold from sales not yet collected | 0 |
| open | Is the stall open? | 0 |
| location | Village of the stall | game's main village name |
| user_mail | Receive a mail when someone buys from your stall | 1 |

## Hooks
- `village`: Bazaar nav.

Provides `bazaar-shop` and `bazaar-create` for shelf modules.

## Database & files
No tables. The peruse page loops over every row in `accounts` and reads three prefs per account, which is slow on large servers.

## Notes
- **Security (all shelves):** the quantity (`number`) and price (`gold`) POST fields are not validated. A negative quantity passes the "do you have that many" check and then *adds* the goods to the player while lowering the stall stock, so a player can create unlimited gems, favor, currency or items. A negative price lets a second account buy from the stall and *receive* gold, while the seller's negative revenue is never collected (only `revenue > 0` is paid out).
- The `enabled` setting is never checked; the nav always shows.
- The sale mail is sent even when the buyer could not afford the item.
- Buy functions in the shelves do not check stock again, so two buyers can drive a stall's stock negative.
- The shop name is free text from a POST form.
- Leaving a shelf module uninstalled while players have stock on it loses that stock (the settings note warns about this).
