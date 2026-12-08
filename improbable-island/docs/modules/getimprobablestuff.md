# Get Improbable Stuff

`improbable-island/modules/getimprobablestuff.php` · **Category:** Travel Specials · **Version:** 2008-08-14 · **Author:** Dan Hall
**Requires:** improbablestuff (Improbable Island's older item module, in this repo)
**Source:** lotgd-archivist/Improbable-Island

## Summary
A forest and travel special event in which the player finds one of Improbable Island's consumable items, or a supply crate with several. It only adds to the item counters of the old `improbablestuff` module, so it is useless without that module.

## What it does
- Fires as a forest event and a travel event (chance 100 each).
- About 74% of the time (`e_rand(0,100) < 75`) the player finds one item, chosen evenly from 13: Small Medkit, Large Medkit, Energy Drink, Nicotine Gum, Power Pill, One-Shot Teleporter, BANG / WHOOMPH / ZAP Grenade, Monster Repellant Spray, Ration Pack, Improbability Bomb, kitten greetings card. Each comes with a short description of how it is used.
- Otherwise the player finds a parachuted crate: each of the 13 items is included independently with about 21% chance (`>= 80` on 0–100). About 5% of crates are empty.
- Items are counted in `improbablestuff` prefs `item1number` … `item13number`.

## Settings
None.

## Player preferences
None of its own (writes `improbablestuff` prefs).

## Hooks
- Event hook `forest` (chance 100).
- Event hook `travel` (chance 100).

## Database & files
None.

## Notes
- The One-Shot Teleporter description differs between the single-item and crate texts (one says it takes you to an Outpost of your choosing, the other back to the Outpost).
- Item descriptions mention the World Map and Stamina, which need other Island modules for the items to work as described.
- Superseded on the Island by the iitems system.
