# Cartographer

`enhanced/mapmaker/mapmaker.php` · **Category:** Village · **Version:** 1.0.0 · **Author:** Eric Baugh
**Requires:** Legend of the Green Dragon Resurrection Enhanced 1.8.0 or later, and the Villages module

> **New for Resurrection Enhanced.** The Cartographer is a new module, not a conversion. It takes its idea from the old [Cartographer](cartographer.md) module, an empty map shop, and I wrote it from that idea alone, without using its code or text. It lives in [enhanced/mapmaker/](../../enhanced/mapmaker/README.md), is tested and listed like a converted module, and installs only from the compatible module list. Its module name is `mapmaker`, because `cartographer` belongs to the original.

## Summary
Players find the villages and roads of the game by going there, and see what they found on a map. A shop in every village sells maps of places they have not seen and buys notes on places nobody has mapped yet.

## What it does
- **Discovery:** a village goes on a player's map the first time the player stands in it. When the player arrives in another village, the road between the two goes on the map, but only when the Villages module allows that journey. Villages are tracked by ID, and a village that is switched off is ignored.
- **The map:** an SVG picture the server generates from a layout of the whole game world. The layout is the same for every player, so a place never moves as it is found, and only the places and roads the player knows are drawn. The capital is a square, the player's home village (the Villages module's home village, which can be a race village) is a small house, and on the capital the house replaces the square. The player's own place has a gold ring, a safe road is a solid line and a dangerous road is red and dashed. A key in the top left corner of the picture shows the shapes that are on the map, and the layout keeps that corner free. The page also says how many places are still unmapped and lists the places and roads in words, marking the capital, the home village and the player's place. That list is what shows when the picture does not.
- **The shop:** a link "The Cartographer" in the market section of every village. Buying a map of one place costs `buyprice` gold and brings the place with its roads to the places the player knows. Selling a place the cartographer has no map of pays `sellprice` gold, to the first seller only; the place then goes into the stock. The village the player is standing in cannot be sold; it can be sold from any other village. The stock starts with the capital, or with every place when `startall` is on.
- **Travel page:** a link "Your map" on the Villages travel page (setting `travellink`).
- **F.A.Q. page:** its own page in the game's F.A.Q., `petition.php?op=faqmodules&module=mapmaker`, with five questions whose answers read the prices from the settings.
- **Safety:** every purchase and sale is a POST with the game's one-use action token and CSRF token, is checked again on the server and changes gold through the game's player mutation. A link or a repeated form changes nothing.
- **Race villages:** a place only while its race module is on; every player can reach one.

## Settings
| Setting | Description | Default |
|---|---|---|
| buyprice | Gold a map of one place costs | 150 |
| sellprice | Gold paid for a place nobody has sold yet (never more than a map costs) | 75 |
| startall | The stock starts with every place | off |
| travellink | Link "Your map" on the Villages travel page | on |

## Player preferences
| Preference | Description |
|---|---|
| lastvillage | ID of the village the player was last seen in (view only) |

## Hooks
Used: `village`, `pre-travel`, `scene`, `villages-deleted`, `delete_character`, `game-reset`, `faq-entries`.

## Database & files
- Tables `mapmaker_known` (acctid, villageid, how, found), `mapmaker_roads` (acctid, a, b; each road once, the lower village ID first) and `mapmaker_atlas` (villageid, soldby, added; the shop's stock). Uninstalling drops all three.
- A setting `layout` caches the layout of the picture, keyed by a hash of the villages and routes.
- `modules/mapmaker.php`, `modules/lib/mapmaker.php` and the banner `assets/mapmaker/scene.webp`.

## Replaces
- Nothing is converted. The old [Cartographer](cartographer.md) (`cartographer`) stays Not planned; this module is the rewrite of its idea.

## Credits
The idea comes from the Cartographer module by sixf00t4 (2005), an empty map shop that other map modules plugged into. No code or text from it is used.
