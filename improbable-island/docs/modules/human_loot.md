# Race:Human - Obtaining Loot in the Council Offices

`improbable-island/modules/human_loot.php` · **Category:** Council Offices · **Version:** 2009-07-21 · **Author:** Dan Hall
**Requires:** a module providing the `counciloffices` hook (counciloffices), and the Island item function `give_item()`
**Source:** lotgd-archivist/Improbable-Island

## Summary
A racial perk for Improbable Island's Human race: once a day, Humans can collect three free items (grenades, medkits, ration packs) from the Council Offices in NewHome. Needs the Island's races, city names and item system.

## What it does
- **Newday**: for Human players, resets the daily count and prints a reminder that free items are waiting in NewHome.
- **Council Offices** (in NewHome, Human, fewer than 3 items taken): "Claim your Free Stuff".
- The clerk lets the player pick three items, one per page: BANG Grenade, WHOOMPH Grenade, ZAP Grenade, Small Medkit or Ration Pack (item ids `banggrenade`, `whoomphgrenade`, `zapgrenade`, `smallmedkit`, `rationpack`). After the third, only "Leave" is offered.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| itemstaken | Number of items taken today | 0 |

## Hooks
- `newday`: resets the count for Humans.
- `counciloffices`: adds the claim link.

## Database & files
None directly; items are given through `give_item()`, which is not defined anywhere in this repo (it belongs to the Island's older item system, not iitems).

## Notes
- The run page checks `itemstaken <= 3`, which would allow a fourth item, but the item links are only offered while fewer than 3 are taken and forced navigation stops direct requests.
- `debug()` prints the count on every page.
- The `counciloffices` hook is also used by misterstern and onslaught in this repo; the counciloffices module in this repo fires it at the bottom of every Council Offices page.
