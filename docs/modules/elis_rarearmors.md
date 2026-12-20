# Seltene Rüstungen (Rare Armours)

`classic-lotgd/elis_rarearmors.php` · **Category:** Eliwoods Module · **Version:** 1.3 · **Author:** Eliwood
**Requires:** None
**Source:** elis_rare.zip from dragonprime-reborn.ca

## Summary
On random "rare days" (default 1 in 20), Pegasus's armour shop sells a much stronger set of armors: every item gets defense 16–30 instead of 1–15, at high prices. German texts; a companion to `elis_rareweapons`.

## What it does
- Once per game day (`newday-runonce`) a roll of 1–`chance2` is compared to `chance1`; if equal, `hasrare` is set for the whole server for that day (default 1 in 20, 5%).
- On a rare day every player's new-day page says "Pegasus has rare and strong armour on offer today!" (in German).
- In the shop, each item with defense N (1–15) is replaced by the configured rare item with defense N + 15 and a fixed price from 25,000 gold (level 1) up to 300,000 gold (level 15).

## Settings
| Setting | Description | Default |
|---|---|---|
| hasrare | Rare items on sale today (set automatically) | 0 |
| chance1 | Which number must be rolled? | 18 |
| chance2 | Roll is between 1 and this number | 20 |
| armor1 … armor15 | Names of the 15 rare items (defense 16 … 30) | Giftüberzogener Brustpanzer, Heilige Kopfbedeckung, Geweihter Schild, Edelsteinverzierter Panzer, Schild der Dunkelheit, Scharf geschliffene Handschuhe aus Eisen, Helm der Finsternis, Handschuhe aus Titan, Kapmfengeluniform, Mumbane, Mystischer Schild, Geweihte Hosen der Götter, Eisernes Shirt, Antimagische Rüstung, Mystischer Schild der alten Magie |

## Player preferences
None.

## Hooks
- `newday-runonce` – daily roll for `hasrare`.
- `newday` – announcement to players.
- `modify-armor` – replaces the shop row's defense, name and price.

## Database & files
None.

## Notes
- The `newday-runonce` hook prints the raw `chance1` and `chance2` values (leftover debug output) to whoever triggers it.
- The hook replaces the whole row array with only id, name, defense and value, dropping any other fields core or other modules put in the row.
- Items bought on a rare day keep their high value, so the normal trade-in returns a large part of the price later.
