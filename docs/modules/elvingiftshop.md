# Elvin gift Shop

`classic-lotgd/elvingiftshop.php` · **Category:** PQcomp · **Version:** 1.55 · **Author:** Lonny Luberts, text modified for elvin gift shop by Niksolo
**Requires:** None
**Source:** elvingiftshop.zip from dragonprime-reborn.ca

## Summary
A village gift shop (elven-themed copy of Lonny Luberts' PQ gift shop) where players pay gold to send another player a named gift with an optional note. Purely social: the recipient only gets a mail.

## Resurrection compatibility
**Not planned for conversion.** An elven copy of the PQ gift shop; the converted `pqgiftshop3` 3.1.0 has its gifts as its "Elven Treasures" shelf.

## What it does
- Adds "<clerk>'s Gift Shop" under the market nav in the `gsloc` village.
- Lists the 12 configured gifts the player can afford (prices from 0 to 3000 gold by default).
- Sending: pick a gift → type part of a name → pick the recipient from up to 100 matches (not yourself) → write an optional note → the gold is taken and the recipient gets a system mail "You have received a gift!" with the gift name and note. Gift names containing "card" are treated as greeting cards (note text says "Inside the card it says").

## Settings
| Setting | Description | Default |
|---|---|---|
| gsloc | Where does the Gift Shop appear | capital village name |
| gsowner | Gift shop clerk name | Finwe |
| gsheshe | Gift shop owner sex (pronoun) | he |
| special | Shop specialty | Elven Enthusiast |
| gift1 / gift1price | Gift 1 and price | Elven Brooch / 0 |
| gift2 / gift2price | Gift 2 and price | Magic Rope / 10 |
| gift3 / gift3price | Gift 3 and price | Elven Cloak / 20 |
| gift4 / gift4price | Gift 4 and price | Silverwood Bow / 40 |
| gift5 / gift5price | Gift 5 and price | Gem Necklace / 60 |
| gift6 / gift6price | Gift 6 and price | Star Necklace / 100 |
| gift7 / gift7price | Gift 7 and price | Ring of Galadriel / 200 |
| gift8 / gift8price | Gift 8 and price | Eternal Love Pendant / 500 |
| gift9 / gift9price | Gift 9 and price | Elven Headdress / 1000 |
| gift10 / gift10price | Gift 10 and price | Gem Bracelet / 1500 |
| gift11 / gift11price | Gift 11 and price | Eternal Love Ear Rings / 2000 |
| gift12 / gift12price | Gift 12 and price | Elven Love Ring / 3000 |

## Player preferences
None.

## Hooks
- `village` – shop link.

## Database & files
No tables; sends mail via `systemmail`.

## Notes
- The file starts with the short open tag `<?`. On servers with `short_open_tag` off (the default in modern php.ini files) the module will not load at all; change it to `<?php`.
- Gift, price and recipient travel in the query string and are trusted at the final step (gold is not re-checked); forced navigation keeps players to the offered links. Gift names with spaces are put into URLs unencoded.
- The search name from POST is escaped with `addslashes`, so the recipient search is not injectable.
- Default gift 1 costs 0 gold, allowing free unlimited gift mails.
