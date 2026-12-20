# Block Core Programs

`classic-lotgd/coreblocker.php` · **Category:** Administrative · **Version:** 1.01 · **Author:** DaveS, idea by Daddlertl and Nightborn
**Requires:** None
**Source:** coreblocker0.zip from dragonprime-reborn.ca

## Summary
Lets an admin hide selected core village locations (gardens, bank, inn, PvP and so on) from the village navigation without editing core files.

## What it does
- On every village page it removes the nav links for each location whose setting is turned on: Gardens, Curious Looking Rock, Gypsy, Hall of Fame, Stables, Bank, Hunter's Lodge, Daily News, Inn, List of Players, FAQ (`petition.php?op=faq`), Mercenary Camp and PvP.
- Blocking uses `blocknav(..., true)` (partial match), so any link starting with that file name is removed from the village page.
- Nothing is shown to players; the links simply disappear. Links to the same pages from other places (other modules, the shades, etc.) are not affected.

## Settings
| Setting | Description | Default |
|---|---|---|
| gardens | Block the Gardens? | 0 |
| rock | Block the Curious Looking Rock? | 0 |
| gypsy | Block the Gypsy? | 0 |
| hof | Block the Hall of Fame? | 0 |
| stables | Block the Stables? | 0 |
| bank | Block the Bank? | 0 |
| inn | Block the Inn? | 0 |
| list | Block the List of Players? | 0 |
| faq | Block the Faq? | 0 |
| lodge | Block the Hunter's Lodge? | 0 |
| news | Block the Daily News? | 0 |
| mercenarycamp | Block the Mercenary Camp? | 0 |
| pvp | Block pvp? | 0 |

## Player preferences
None.

## Hooks
- `village` – calls `blocknav` for each enabled location.

## Database & files
None.

## Notes
- This only hides links; it does not stop direct access to the pages by other routes. Because of core forced navigation a player cannot type the URL in, but any other page that links to, say, `bank.php` still works.
