# Meat School

`improbable-island/modules/meatschool.php` · **Category:** Village · **Version:** 2009-04-13 · **Author:** Dan Hall AKA CavemanJoe, ImprobableIsland.com
**Requires:** None declared (needs staminasystem and meatsystem; optional medals)
**Source:** lotgd-archivist/Improbable-Island

## Summary
Maiko's Cookery Academy in Kittania: the first visit teaches the player to butcher and cook monster meat (unlocking the meatsystem), and later visits sell lessons that train the "Cleaning the Carcass" and "Cooking" stamina actions at boosted XP. Needs the Improbable Island staminasystem and meatsystem modules.

## What it does
- **Village nav** "Maiko's Cookery Academy" (fight section), only in Kittania (hook condition). The maikopan quest temporarily replaces this nav.
- **First visit**: a free introductory lesson; creates the player's "Cleaning the Carcass" and "Cooking" stamina actions and sets meatsystem `meatsmith` to 1.
- **Later visits** (only at full, 100% stamina): lessons cost 10 gold each, with 1, 5 (50 gold) or 10 (100 gold) lesson courses for either action. Each lesson performs the action once under a stamina buff with 2.5x XP at normal stamina cost. Multi-lesson courses stop once the player falls below full stamina.
- Training awards the medals module's `maiko_train` medal if medals is active.

## Settings
None.

## Player preferences
None (uses meatsystem's `meatsmith` pref).

## Hooks
- `village` – Academy nav in Kittania (conditional hook).

## Database & files
No tables.

## Notes
- Needs staminasystem and the meatsystem module (`meatsmith` pref; meatsystem itself is not included in this repo, only iitems_meatsystem). Optional medals.
- The course navs check that the player can afford the whole course (50/100 gold), unlike insultschool.
- The level-up message is printed with the action name where the level number should be (extra `$training` argument).
- The stamina buff name is written as `"Maiko\'s Training"` inside double quotes, so it shows a literal backslash.
- The village hook calls `addnav($args['fightnav'])` without first setting its translation schema.
