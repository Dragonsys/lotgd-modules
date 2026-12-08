# Vigour Mortis

`improbable-island/modules/pub_newpittsburgh.php` · **Category:** Pubs · **Version:** 2010-09-24 · **Author:** Dan Hall / Emily Hall
**Requires:** None (drinks come from `pub_newpittsburgh_drinks`)
**Source:** lotgd-archivist/Improbable-Island

## Summary
The pub of the New Pittsburgh outpost: a chat room with a bartender (George) who sells drinks. This module is only the room and the menu framework; the drinks themselves are supplied by `pub_newpittsburgh_drinks` through hooks. It uses only stock functions apart from needing a location named "New Pittsburgh".

## What it does
- When the player is in the village whose location is `New Pittsburgh`, "Vigour Mortis" is added under the village's tavern nav section.
- The main room shows a description (a wrecked zombie bar, plus one of three random flavour lines), a pub-sign image and a commentary area (section `pub_newpittsburgh`). Other modules can add navs through the `pub_newpittsburgh` hook.
- Talking to George raises `pub_newpittsburgh_bartender` with an empty drinks list and a greeting text; each drink a module adds becomes a nav "Name (price Req)". If the player cannot afford a drink, it is shown as an inactive nav.
- Choosing a drink raises `pub_newpittsburgh_drink` with the drink key; the drinks module charges and applies the effect. Links then return to the bar or the lounge.
- No daily limits are enforced here.

## Settings
None.

## Player preferences
None.

## Hooks
- `village` – adds the pub link in New Pittsburgh.

Hooks it raises for other modules: `pub_newpittsburgh` (lounge), `pub_newpittsburgh_bartender` (args `drinks`, `text`, `blockreturnnav`; each drink may set `blockdrink`), `pub_newpittsburgh_drink` (args `drink`, `blockbarnav`, `blockreturnnav`).

## Database & files
Commentary section `pub_newpittsburgh`. Uses the image `images/pubsigns/newpittsburgh.png`, which is not included in this repo.

## Notes
- Needs a city named "New Pittsburgh" (Improbable Island's world). Change the location string and image path to use it elsewhere.
