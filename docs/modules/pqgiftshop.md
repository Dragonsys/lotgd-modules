# PQ Gift Shop

`classic-lotgd/pqgiftshop.php` · **Category:** PQcomp · **Version:** 2.22 · **Author:** Lonny Luberts
**Requires:** None (uses friendlist if present)
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
A village gift shop where players buy one of twelve configurable gifts for another player. The recipient gets a system mail with an optional note. This is the Shinobi Legends copy of Lonny Luberts' PQ Gift Shop.

## Resurrection compatibility
**Not planned for conversion.** The same shop as the converted `pqgiftshop3`, whose 3.1.0 has this shop's gifts as its "Gifts for Your Sweetie" shelf.

## What it does
- **Village** (only in `gsloc`): "<owner>'s Gift Shop" under the market nav.
- The shop lists every gift the player can afford, as links showing name and gold price.
- Buying: pick a gift, then type a name to search. An exact login match is used if there is exactly one; otherwise a name search returns up to 500 matches. Pick the recipient, then write an optional note (a card message if the gift name contains "card"). The gift's price is deducted, and the recipient gets "You have received a gift!" with the sender, gift, shop name and note.
- If the friendlist module lists the recipient in the player's `ignored` pref, the gift is refused.
- Gifts have no game effect beyond the mail.

## Settings
| Setting | Description | Default |
|---|---|---|
| gsloc | Where does the Gift Shop appear | capital |
| gsowner | Gift Shop clerk name | Paula |
| gsheshe | Gift Shop owner sex (pronoun) | she |
| special | Shop specialty | sweetie |
| gift1 / gift1price | Gift 1 and price | Four Leaf Clover / 0 |
| gift2 / gift2price | Gift 2 and price | Christmas Card / 10 |
| gift3 / gift3price | Gift 3 and price | Thank You Card / 20 |
| gift4 / gift4price | Gift 4 and price | Birthday Card / 40 |
| gift5 / gift5price | Gift 5 and price | FruitCake / 60 |
| gift6 / gift6price | Gift 6 and price | Bottle of Eggnog / 100 |
| gift7 / gift7price | Gift 7 and price | Box of Chocolates / 200 |
| gift8 / gift8price | Gift 8 and price | Teddy Bear / 500 |
| gift9 / gift9price | Gift 9 and price | Bouquet of Roses / 1000 |
| gift10 / gift10price | Gift 10 and price | Snow Globe / 1500 |
| gift11 / gift11price | Gift 11 and price | Gold Band / 2000 |
| gift12 / gift12price | Gift 12 and price | 24K Diamond Ring / 3000 |

## Player preferences
None.

## Hooks
- `village`: shop nav in `gsloc`.

## Database & files
- Reads `accounts`. Sends system mail.
- The page body lives in `modules/pqgiftshop/pqgiftshop.php`.

## Notes
- **Security:** the POSTed recipient name is `stripslashes`'d and put unescaped into the first lookup (`login LIKE '$rawwhom'`), so it is SQL-injectable. The fallback name search uses `addslashes`.
- The gift name and price travel in the query string (`op2`, `price`). Forced navigation prevents tampering, but the gold is deducted at the last step without re-checking that the player still has enough.
- The default first gift costs 0 gold, so players can send unlimited free gift mails.
- The ignore message has a `%s` with no argument; PHP 8's `sprintf` throws an error there.
