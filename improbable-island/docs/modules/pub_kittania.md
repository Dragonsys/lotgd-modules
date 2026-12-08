# The Sunny Spot

`improbable-island/modules/pub_kittania.php` · **Category:** Pubs · **Version:** 2010-09-24 · **Author:** Dan Hall / Emily Hall
**Requires:** None (drinks come from `pub_kittania_drinks`)
**Source:** lotgd-archivist/Improbable-Island

## Summary
The pub of the Kittania outpost: a chat room with a bartender (Miu-Miu) who sells drinks. This module is only the room and the menu framework; the drinks themselves are supplied by `pub_kittania_drinks` through hooks. It uses only stock functions apart from needing a location named "Kittania".

## What it does
- When the player is in the village whose location is `Kittania`, "The Sunny Spot" is added under the village's tavern nav section.
- The main room shows a description (a large treehouse with hammocks, with one of three random lines about Miu-Miu), a pub-sign image and a commentary area (section `pub_kittania`). Other modules can add navs through the `pub_kittania` hook.
- Talking to Miu-Miu raises `pub_kittania_bartender` with an empty drinks list and a greeting text; each drink a module adds becomes a nav "Name (price Req)". If the player cannot afford a drink, it is shown as an inactive nav.
- Choosing a drink raises `pub_kittania_drink` with the drink key; the drinks module charges and applies the effect. Links then return to the bar or the lounge.
- No daily limits are enforced here.

## Settings
None.

## Player preferences
None.

## Hooks
- `village` – adds the pub link in Kittania.

Hooks it raises for other modules: `pub_kittania` (lounge), `pub_kittania_bartender` (args `drinks`, `text`, `blockreturnnav`; each drink may set `blockdrink`), `pub_kittania_drink` (args `drink`, `blockbarnav`, `blockreturnnav`).

## Database & files
Commentary section `pub_kittania`. Uses the image `images/pubsigns/kittania.png`, which is not included in this repo.

## Notes
- Needs a city named "Kittania" (Improbable Island's world). Change the location string and image path to use it elsewhere.
