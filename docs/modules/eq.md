# Ekwipunek (Equipment)

`classic-lotgd/eq.php` · **Category:** Ciuf · **Version:** 0.1.0 · **Author:** Ciuf
**Requires:** None declared (uses the `rep` module's `rep` pref; optionally `donator`)
**Source:** lotgd-archivist/smok (modules)

## Summary
An unfinished Polish equipment system: item slots in the character stats, a smith's shop, random item drops, upgrade stones and a player market for stones. It cannot equip items, depends on constants and files it does not include, and has SQL injection and item-duplication holes. Not usable as-is.

## Resurrection compatibility
**Not started.** Would need a complete rewrite: it is an unfinished Polish module that cannot equip anything.

## What it does
- **Village:** "Itemkowe Centrum" (item centre) nav, leading to a smith page with commentary (section `EQ`) and three areas:
  - **Sklep (shop):** lists items with `inshop = 1` (attack, defence, max HP, forest fights, travel effects, buy/sell price) and the player's unequipped items. Buying costs gold (free for SU_MEGAUSER). Selling gives the item's sell price; upgraded items are also deleted from the item table.
  - **Kowal ulepszacz (upgrade smith):** choose one of your unequipped items and an upgrade stone (a jQuery preview shows the result). Roll 0–100: ≤ `impchance` succeeds (a new "+N" item is created with the stone's `implvlinc` added to the stats flagged in `implvlimpact`, stone used up); otherwise below `100 - burnchance` nothing happens (stone lost); else the item burns (item and stone lost). Megausers lose nothing.
  - **Handel kamieniami (stone trading):** list your stones for sale at a typed price (limit 5 listings, 15 for `donator` status holders), buy other players' stones (the seller's gold is credited and they get a system mail), or cancel your own listing.
- **Character stats:** an "EQ" block with nine slots (head, shoulders, necklace, armour, ring, weapon, belt, trousers, shoes) showing equipped items with an AJAX "[Zdejmij]" (take off) link, and an "(otworz)" link to `eqshow.php`.
- **Unequip:** subtracts the item's attack/defence/max HP and resets the weapon to "Lapska" (paws) or armour to "Koszula" (shirt).
- **Drops:** after each won battle a random droppable item whose `dropchance` beats a 0–100 roll may be given, if the player meets its minimum DKs, minimum reputation and race.

## Settings
None.

## Player preferences
None.

## Hooks
- `charstats`: equipment slots and the unequip script.
- `battle-victory`: item drop.
- `village`: item centre nav.

## Database & files
- Creates tables `eqitems`, `eqstones`, `accounts_eqitems`, `accounts_eqstones` (uninstall does not drop them). No item or stone data is included.
- Uses `images/uscroll.GIF` / `lscroll.GIF` (core images), `eqshow.php` (not included) and jQuery from `http://code.jquery.com/jquery-latest.min.js`.

## Notes
- **Missing pieces:** the constants `EQ_HEAD` ... `EQ_SHOES` and `EQ_ATK` ... `EQ_T` are never defined (fatal on PHP 8 as soon as they are used); there is no way to equip an item (nothing sets `equipped = 1`); there is no way to obtain stones (stone `dropchance` is unused); forest-fight and travel effects are never applied.
- **Security (POST):** the upgrade form's `item` and `stone` values (`$_POST`) and the stone sale `price` go into SQL unescaped (SQL injection).
- **Item/stone abuse:** the upgrade looks up the item and the stone by id without checking the player owns them; deleting the "used" rows then silently does nothing. A player who edits the form values can upgrade any item, including shop items they do not own, with any stone, repeatedly, and keep the results.
- **Negative prices:** the sale price is not validated; a negative price makes a buyer gain gold and the seller lose it, which can be used to move gold between characters. The seller's gold is updated from a value read earlier, so concurrent changes to their gold can be lost.
- Unequip runs as an AJAX GET to a forced-nav link; that request clears the page's allowed navs, so the next click on the page goes to badnav. It also subtracts stats before checking the item was actually equipped.
- File-level `require_once("common.php")`.
