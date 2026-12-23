# Core Program Nav Mover

`classic-lotgd/coremove.php` · **Category:** Administrative · **Version:** 1.0 · **Author:** DaveS, idea by bodinxx
**Requires:** None
**Source:** coremove0.zip from dragonprime-reborn.ca

## Summary
Moves core village nav links (Forest, PvP, bank, inn, stables, etc.) into a different village nav section (City Gates, Blades Boulevard, Market Street or Tavern Street).

## Resurrection compatibility
**Not planned for conversion.** It moves core village links under another nav heading, and I took its converted copy out.

## What it does
- For each location switched on, the module removes the original village link with `blocknav` and re-adds it under the chosen heading, linking to `<file>.php?1` (the `?1` keeps the new link from being caught by the block).
- Locations covered: Forest, Slay Other Players, Mercenary Camp, Hunter's Lodge, Weaponry, Armor, Bank, Gypsy Tent, Clan Halls, Curious Looking Rock, Gardens, Inn and Stables. The inn's label uses the `innname` game setting when the install is the 1.1.1 Dragonprime Edition.
- With the `cities` module active: in the capital it handles locations 2–13 (not the Forest); in other cities it handles 1–11 (not the Inn or Stables).

## Settings
Each location has an on/off setting and a destination enum (1 City Gates, 2 Blades Boulevard, 3 Market Street, 4 Tavern Street; the current section is left out of each list).

| Setting | Description | Default |
|---|---|---|
| forest / move1 | Move Forest nav? / to | 0 / 1 |
| pvp / move2 | Move Slay Other Players nav? / to | 0 / 1 |
| mercenarycamp / move3 | Move Mercenary Camp nav? / to | 0 / 1 |
| lodge / move4 | Move Hunter's Lodge nav? / to | 0 / 1 |
| weapons / move5 | Move Weaponry nav? / to | 0 / 1 |
| armor / move6 | Move Armor nav? / to | 0 / 1 |
| bank / move7 | Move Bank nav? / to | 0 / 1 |
| gypsy / move8 | Move Gypsy Tent nav? / to | 0 / 1 |
| clan / move9 | Move Clan Halls nav? / to | 0 / 1 |
| rock / move10 | Move Curious Looking Rock nav? / to | 0 / 1 |
| gardens / move11 | Move Gardens nav? / to | 0 / 1 |
| inn / move12 | Move Inn nav? / to | 0 / 1 |
| stables / move13 | Move Stables nav? / to | 0 / 1 |

## Player preferences
None.

## Hooks
- `village` – blocks and re-adds the selected links under the chosen section header.

## Database & files
None.

## Notes
- The re-added link drops any original query string (e.g. `pvp.php` is re-added without parameters). `blocknav` is an exact match here, so if the core link carries a query string it may not be removed and the location would show twice.
- Several `move` enums default to 1 (City Gates) even where City Gates is not offered in the list; the effective default is City Gates.
