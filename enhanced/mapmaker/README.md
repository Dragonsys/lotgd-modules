# Cartographer

`mapmaker.php` · **Category:** Village · **Version:** 1.0.0 · **Author:** Eric Baugh

**Status:** ✨ New for Resurrection Enhanced

Needs Resurrection Enhanced 1.8.0 or later and the Villages module (bundled with the game).

The module is named `mapmaker` and shows "Cartographer" in the game. It cannot use the name `cartographer`, because the
original module of that name is in `classic-lotgd/`.

Download: <https://github.com/Dragonsys/lotgd-modules/raw/master/enhanced/mapmaker/mapmaker.zip>

## What it does
Players find the villages and roads of the game by going there, and see what they found on a map. They can buy maps of
places they have not seen, and sell what they found first.

- **Discovery:** a village goes on a player's map the first time the player stands in it. A road goes on the map when the
  player travels it: the module remembers the village the player was in last and, when the player arrives in another one,
  records the road between the two, but only when the Villages module allows that journey. Everything uses village IDs,
  never names, and a village that is switched off is ignored.
- **The map:** a picture (SVG) drawn by the server, with the places the player knows as dots, the capital as a square, the
  player's home village as a small house (the Villages module's `villages_home()`: the `homecity` preference, which can be
  a race village, else the capital; where home is the capital the house is drawn instead of the square), the place the
  player is in ringed in gold (around whichever shape is there), and the known roads as lines. A safe road is a solid line;
  a dangerous road (as the Villages module judges it) is red and dashed. A key in the top left corner of the picture (a
  small box drawn in the SVG) shows the shapes that are on the map, each with its meaning in words. The layout keeps that
  corner free (no place, name or road goes under the key), the same for every player, so a place never moves. A line says
  "N places are still unmapped" and a list under the picture gives the same facts in words, marking the capital,
  "(your home)" and "(you are here)". The picture has a title and a description for screen readers (the key is part of the
  picture, and the list says the same in words); the list is also what shows when the picture does not.
- **The shop:** a link "The Cartographer" in the village's market section, in every village. It shows the map, the maps for
  sale and the places the player can sell. The page shows a banner (`assets/mapmaker/scene.webp`).
- **Buying:** a map of one place costs `buyprice` gold (150). It puts the place on the player's map together with its roads
  to the places the player already knows. Only places a road leads to are offered, and only places the cartographer has a
  map of (see "Stock").
- **Selling:** a player who has been to a place the cartographer has no map of can sell it for `sellprice` gold (75, never more
  than a map costs). Only the first seller is paid; the place then goes into the stock for everyone to buy. A map that was
  bought cannot be sold. The place the player is in now is never offered and is refused on the server: the cartographer
  will not buy notes on the very village he sits in, so the player must bring notes from elsewhere. The same place can be
  sold from any other village.
- **Stock:** the shop starts with the capital only. It grows as players sell what they found. The setting `startall` makes the
  cartographer start with every place, so that nothing is left to sell.
- **Travel page:** the Villages travel page gets a link "Your map" while `travellink` is on.
- **F.A.Q.:** its own page in the game's F.A.Q., `petition.php?op=faqmodules&module=mapmaker`, titled "Cartographer: Frequently
  Asked Questions", with five questions: what the shop is, how places get on the map, what the lines mean, how to buy and
  how to sell. The prices are read from the settings. The questions are not on the shared module page.
- Every purchase and sale is a POST with the game's one-use action token and the CSRF token, is checked again on the server,
  changes the player's gold through the game's player mutation (so a second request cannot spend the same gold) and writes
  a debuglog line. A link, a stale form or a repeated form changes nothing.

## Pages
- The shop: `runmodule.php?module=mapmaker&op=shop`
- The map alone: `runmodule.php?module=mapmaker&op=map` (the "Your map" link on the Travel page)
- `op=buy` and `op=sell` take a POST only.

## Design
### How the roads are stored
A road is an unordered pair of village IDs, stored once with the lower ID first (`a` below `b`), per player, in
`mapmaker_roads`. The direction a player travelled is not kept: a road found one way shows as a line, and the picture draws
a line only while the Villages module still has the road open in at least one direction. If the game's staff close a road
later, it leaves the picture and comes back if they open it again. A road is red and dashed when the Villages module judges a
journey over it dangerous in either direction.

### Layout of the picture
The whole graph of active villages and their roads is laid out once, the same way for every player, so a place never moves
as a player finds more of the world. The layout is a force-directed (Fruchterman-Reingold) layout: 300 rounds starting from a
ring whose order comes from a checksum of each village ID, so the result is the same every time, with the capital (or the lowest
village ID when there is no capital) held in the middle. It then stretches each side of the middle to fill the 800 by 500
drawing and pushes labels apart so two names do not overlap, keeping the top left corner (about 210 by 148 units) clear for the
key, which the picture draws there. The picture also cuts the roads away under the key's box. The result is cached in the module setting `layout` with a hash of
the villages and roads it was built from; when a village or a route changes, the hash differs and the layout is worked out
again. A damaged cache entry is also worked out again.

Edges come from the Villages module's route rows: a village with routes is joined to the villages listed, a village with no
route rows (it reaches every village) is joined to the middle only, and a group with no link to the rest is joined to the middle
so the picture stays in one piece.

### Race villages
A race village is a place only while its race module is on (`villages_race_on`). Any player can travel to one, because the
race modules give every player the road, so the module does not filter by the player's race. Its roads follow the Villages
module's rules like any other road.

### Places that cannot be bought
A village that no road leads to (its `travel` setting is 0 and it is not the capital) is found only by standing in it. Its map
is never offered for sale.

## Installing on Resurrection
1. Unzip `mapmaker.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `mapmaker.php` in `modules/`, `lib/mapmaker.php` in `modules/lib/`, its `LICENSE` and the banner in
   `assets/mapmaker/` and this README in `docs/mapmaker/README.md`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `mapmaker` is on the game's compatible
   module list once it has been tested, and the Modules page installs it only while each of its PHP files is the tested one
   (line ends aside). On Resurrection itself, which installs only its bundled modules, add `'mapmaker'` to
   `resurrection_bundled_modules()` and `'mapmaker' => '1.0.0'` to `resurrection_bundled_module_versions()` in
   `lib/installer/bundled_modules.php` instead.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it. The Villages module
   must be active.

I used the game's `pre-travel` hook for the "Your map" link, which Villages fires every time the Travel page opens.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| buyprice | Gold a map of one place costs | int | 150 |
| sellprice | Gold the cartographer pays for a place nobody has sold yet (never more than a map costs) | int | 75 |
| startall | The cartographer starts with a map of every place (nothing to sell) | bool | off |
| travellink | Add a link "Your map" to the Villages travel page | bool | on |

The module also keeps the cached layout of the picture in a setting `layout` that it sets itself (see "Layout of the picture"); do not edit it.

## Preferences
| Preference | Description |
|---|---|
| lastvillage | ID of the village the player was last seen in (view only) |

## Tables
`mapmaker_known` (acctid, villageid, how `visit` or `bought`, found), `mapmaker_roads` (acctid, a, b) and `mapmaker_atlas`
(villageid, soldby, added), the shop's stock for the whole game. Uninstalling the module drops the three tables. A
character's rows go when the character is deleted (the stock keeps the place and forgets the seller), a village's rows go
when the village is deleted, and a game reset empties the maps and roads and sets the stock back to the capital.

## Limits on Resurrection
- The module needs the Villages module and does nothing without it: the shop says it is shut and no links are shown.
- A dragon kill changes nothing: maps, roads and gold stay.

## Credits
The idea comes from the Cartographer module by sixf00t4 (2005), an empty map shop that other map modules plugged into. This
is a new module, not a conversion: it does what the original does not, and no code, text or template of the original is used.

## License
My own work, released under the Creative Commons Attribution-NonCommercial-ShareAlike 4.0 International license
([legal code](https://creativecommons.org/licenses/by-nc-sa/4.0/legalcode)), as stated in [LICENSE](../../LICENSE). If you share
or change it, keep its credits, do not use it for commercial gain, and share your version under the same license. The banner
picture (`assets/mapmaker/scene.webp`) is generated by Dragonsys and licensed CC BY-SA 4.0; see
`assets/mapmaker/LICENSE`.
