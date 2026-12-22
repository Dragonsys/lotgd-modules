# PQ Gift Shop 2

`classic-lotgd/pqgiftshop2.php` · **Category:** PQcomp · **Version:** 2.22 · **Author:** Lonny Luberts
**Requires:** None
**Source:** NB-Core/modules, _old_dragonprime_snapshot (pqgiftshop98.zip)

## Summary
A second, independently configured copy of Lonny Luberts' PQ Gift Shop: a village shop where a player buys one of twelve gifts for another player, who receives it as a system mail with an optional note. This copy ships with a "gifts for your enemies" theme (lump of coal, coffin, etc.).

## Resurrection compatibility
**Not planned for conversion.** The same shop as the converted `pqgiftshop3`, whose 3.1.0 has this shop's gifts as its "Gag Gifts for Your Enemies" shelf.

## What it does
- **Village** (only when the player is in `gsloc`): "<clerk>'s Gift Shop" under the market nav.
- The shop lists every gift whose price the player can currently afford (gold), as links "name - price gold".
- After picking a gift the player types (part of) the recipient's name. The name is turned into a loose pattern (`%a%b%c%`) and matched against character names, excluding the buyer, up to 100 results ordered by level.
- The player picks a recipient, then writes an optional note ("message in the card" if the gift name contains "card"). On sending, the price is deducted and the recipient gets a system mail "You have recieved a gift!" naming the sender, the gift and the shop, plus the note.
- No daily limit; buying is unlimited as long as the player has gold.

### How the copies relate
`pqgiftshop98.zip` contained `pqgiftshop.php` plus a shared page script `lib/pqgiftshop.php`, and two extra copies, `pqgiftshop2.php` and `pqgiftshop3.php`, so a server can run up to three differently themed shops. All three set `$shope` to their own module name and include the same `modules/lib/pqgiftshop.php`, which builds the page. The zip's own main file and lib are kept unchanged in `modules/pqgiftshop2/pqgiftshop98/` (the lib there is identical to `modules/lib/pqgiftshop.php`). The repo's `modules/pqgiftshop.php` is a different, later Shinobi Legends version that uses `modules/pqgiftshop/pqgiftshop.php` and is not related to this lib file at runtime.

## Settings
| Setting | Description | Default |
|---|---|---|
| gsloc | Where does the Gift Shop appear | game's village name |
| gsowner | Gift Shop Clerk Name | Blayze |
| gsheshe | Gift Shop Owner Sex (pronoun used in text) | he |
| special | Shop Specialty ("gifts for your ...") | enemies |
| gift1 / gift1price | Gift 1 and its gold price | Lump of Coal / 0 |
| gift2 / gift2price | Gift 2 | Sorry I am going to slay you card / 10 |
| gift3 / gift3price | Gift 3 | Bag of Cow chips / 20 |
| gift4 / gift4price | Gift 4 | Smelly Gym Sock / 40 |
| gift5 / gift5price | Gift 5 | You stink Card / 60 |
| gift6 / gift6price | Gift 6 | Gross warted frog / 100 |
| gift7 / gift7price | Gift 7 | Stick of Deodorant / 200 |
| gift8 / gift8price | Gift 8 | Mask to cover your face / 500 |
| gift9 / gift9price | Gift 9 | How to battle and win manual / 1000 |
| gift10 / gift10price | Gift 10 | Bucket of Putrid Mud / 1500 |
| gift11 / gift11price | Gift 11 | Cartload of Horse Manure / 2000 |
| gift12 / gift12price | Gift 12 | Coffin for you / 3000 |

## Player preferences
None.

## Hooks
- `village`: adds the shop link in the configured location.

## Database & files
- No tables of its own; reads `accounts` for the recipient search and uses core `systemmail`.
- Includes `modules/lib/pqgiftshop.php` (shared with pqgiftshop3 and the zip's original pqgiftshop).
- `modules/pqgiftshop2/pqgiftshop98/` holds the zip's original `pqgiftshop.php` and `lib/pqgiftshop.php` (reference copies, not loaded).

## Notes
- The file opens with the short tag `<?` instead of `<?php`; on servers with `short_open_tag` off the file is printed as text instead of run. The zip's original `pqgiftshop.php` uses `<?php`.
- The gift name and price travel in the query string (`op2`, `price`) and the final step deducts `price` without checking again that the player still has the gold. It depends on the game's forced navigation to stop anyone editing those values.
- Gift names are put into URLs and HTML attributes unencoded; a gift name containing a quote or `&` breaks the links.
- The recipient search text is `addslashes`'d before the query; the note is passed to `systemmail` as typed.
- If the search finds nobody, "No on matching that name found." is shown but the "Choose who to send your gift to" header still appears.
