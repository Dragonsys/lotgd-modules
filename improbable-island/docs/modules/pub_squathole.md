# Booz

`improbable-island/modules/pub_squathole.php` · **Category:** Pubs · **Version:** 2010-10-25 · **Author:** Dan Hall / Emily Hall
**Requires:** None (drinks come from `pub_squathole_drinks`)
**Source:** lotgd-archivist/Improbable-Island

## Summary
The pub of the Squat Hole outpost: a chat room with a bartender (Chlamydia) who sells drinks. This module is only the room and the menu framework; the drinks themselves are supplied by `pub_squathole_drinks` through hooks. It uses only stock functions apart from needing a location named "Squat Hole".

## What it does
- When the player is in the village whose location is `Squat Hole`, "Booz" is added under the village's tavern nav section.
- The main room shows a description (a pub made of drooping tarpaulins and beer kegs, plus one of three random scenes), a pub-sign image and a commentary area (section `pub_squathole`). Other modules can add navs through the `pub_squathole` hook.
- Talking to Chlamydia raises `pub_squathole_bartender` with an empty drinks list and a greeting text; each drink a module adds becomes a nav "Name (price Req)". If the player cannot afford a drink, it is shown as an inactive nav.
- Choosing a drink raises `pub_squathole_drink` with the drink key; the drinks module charges and applies the effect. Links then return to the bar or the lounge.
- No daily limits are enforced here.

## Settings
None.

## Player preferences
None.

## Hooks
- `village` – adds the pub link in Squat Hole.

Hooks it raises for other modules: `pub_squathole` (lounge), `pub_squathole_bartender` (args `drinks`, `text`, `blockreturnnav`; each drink may set `blockdrink`), `pub_squathole_drink` (args `drink`, `blockbarnav`, `blockreturnnav`).

## Database & files
Commentary section `pub_squathole`. Uses the image `images/pubsigns/squathole_1.png`, which is not included in this repo.

## Notes
- Needs a city named "Squat Hole" (Improbable Island's world). Change the location string and image path to use it elsewhere.
