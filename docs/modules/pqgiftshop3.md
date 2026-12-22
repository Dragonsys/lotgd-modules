# PQ Gift Shop 3

`classic-lotgd/pqgiftshop3.php` · **Category:** PQcomp · **Version:** 2.22 · **Author:** Lonny Luberts
**Requires:** None
**Source:** NB-Core/modules, _old_dragonprime_snapshot (pqgiftshop98.zip)

## Summary
The third copy of Lonny Luberts' PQ Gift Shop from `pqgiftshop98.zip`: a village shop where players buy one of twelve gifts for another player, delivered as a system mail with an optional note. This copy is themed as gifts for "Fellow Warriors". It behaves exactly like [PQ Gift Shop 2](pqgiftshop2.md); only the module name, clerk and default gift list differ.

## What it does
- **Village** (only in `gsloc`): "<clerk>'s Gift Shop" under the market nav.
- Lists every gift the player can afford, asks for (part of) a recipient name, lets the player pick from up to 100 matching characters (the buyer excluded), then asks for an optional note. On sending, the gold price is deducted and the recipient gets a "You have recieved a gift!" system mail with the gift name and note. If the gift name contains "card" the note is worded as the card's text.
- No daily limit.

The three files `pqgiftshop.php` (zip original, kept in `modules/pqgiftshop2/pqgiftshop98/`), `pqgiftshop2.php` and `pqgiftshop3.php` all include the same shared page script `modules/lib/pqgiftshop.php`, passing their own module name. See [pqgiftshop2](pqgiftshop2.md) for details. The repo's `modules/pqgiftshop.php` is a separate Shinobi Legends version that does not use that lib file.

## Settings
| Setting | Description | Default |
|---|---|---|
| gsloc | Where does the Gift Shop appear | game's village name |
| gsowner | Gift Shop Clerk Name | Moejo |
| gsheshe | Gift Shop Owner Sex (pronoun used in text) | he |
| special | Shop Specialty ("gifts for your ...") | Fellow Warriors |
| gift1 / gift1price | Gift 1 and its gold price | Piece of Petrified Pony Dung / 0 |
| gift2 / gift2price | Gift 2 | Lizard Skull / 10 |
| gift3 / gift3price | Gift 3 | Weapon Sharpener / 20 |
| gift4 / gift4price | Gift 4 | Nice Kill Card / 40 |
| gift5 / gift5price | Gift 5 | Squirrel Powered Razor / 60 |
| gift6 / gift6price | Gift 6 | Metal Skull Cap / 100 |
| gift7 / gift7price | Gift 7 | Bottle of Worm Juice Cologne / 200 |
| gift8 / gift8price | Gift 8 | Monogrammed Ale Grail / 500 |
| gift9 / gift9price | Gift 9 | Tablet of Emotive Stones / 1000 |
| gift10 / gift10price | Gift 10 | Buddha Mirror / 1500 |
| gift11 / gift11price | Gift 11 | Dragon Crystal Ball / 2000 |
| gift12 / gift12price | Gift 12 | Stained Glass Pentacle / 3000 |

## Player preferences
None.

## Hooks
- `village`: adds the shop link in the configured location.

## Database & files
- No tables; reads `accounts` for the recipient search and sends core system mail.
- Includes `modules/lib/pqgiftshop.php`.

## Notes
- Opens with the short tag `<?`; it does not run on servers with `short_open_tag` off.
- Same lib behaviour as pqgiftshop2: gift name and price are carried in the query string and the price is deducted at the end without checking the player's gold again (it depends on forced navigation); gift names are not URL/HTML encoded, so names with quotes or `&` break the links. The recipient search text is `addslashes`'d.
