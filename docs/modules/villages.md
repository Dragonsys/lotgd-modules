# Villages

`game: modules/villages.php` · **Category:** Village · **Version:** 1.0.0 · **Author:** Eric Baugh
**Requires:** Legend of the Green Dragon Resurrection Enhanced 1.8.0 or later

> **Bundled with Resurrection Enhanced.** Villages is a clean-room rewrite of Multiple Cities (`cities`) and City Prefs (`cityprefs`). I wrote it for [Legend of the Green Dragon Resurrection Enhanced](https://github.com/Dragonsys/lotgd-resurrection-enhanced), and the game ships it from version 1.8.0, which is still in development. Its code lives in the game's repository, not here, and it is never on the compatible module list. A fresh install has it installed but switched off. On a server that ran the old `cities` module, the upgrade switches it on and brings the old settings across.

## Summary
The game's multi-village system. The default village becomes the capital, and staff can add more villages, each with its own texts, chat and features. Players travel between villages, a few times a day for free and then at the cost of a forest fight, and may be ambushed on the road.

## What it does
- **Villages:** staff add, edit, switch off and delete villages on a staff page, without editing any code. Each village has:
  - its own name, description, clock, calendar and nav headings, and its own chat;
  - a road type: safe, dangerous, or not reachable by travel;
  - an optional list of the villages it has roads to.
  The capital takes its name from the game's village name setting and keeps in step with it.
- **Features per village:** staff choose which places (inn, stables, forest, training and so on) and which module features each village hides. Each can be hidden from everyone or only from visitors whose home is elsewhere. The defaults match the old Cities layout. Wherever the forest is hidden, a Healer's Hut link is added.
- **Travel:** every village gets a Travel link at its gate. Each day a player has a number of free trips (default 3, plus any extra their mount gives). After those, each trip costs one forest fight. With neither left, the player can't travel. The race modules add their home villages to the travel page as before.
- **Road ambushes:** each trip may be waylaid. The chance (default 50% on safe roads, 66% on dangerous ones) is lower for players with few dragon kills. A waylaid traveller meets a travel event, or fights a forest creature of their level. Winning continues the trip, losing is a normal forest death, and running away may succeed.
- **Home village:** the player's home village and remaining free trips show in their stats. Missing a master's challenge while away from home uses up a trip.
- **Hooks:** for other modules: `travel`, `pre-travel`, `villages-count-travels`, `villages-usetravel`, `villages-blocked` and `villages-deleted`. Modules can also keep per-village settings.

## What it leaves out
The old module had bugs that Villages doesn't reproduce:
- The player could choose whether a road was dangerous.
- The player could send any location name.
- The staff no-risk travel link worked for anyone.
- Continuing a trip skipped its cost and rolled the ambush again.
- The settings check never ran.

In Villages, the server decides the road type, every trip is paid once, and staff links work only for staff.

## Replaces
- [Multiple Cities](cities.md) (`cities`)
- City Prefs (`cityprefs`): its per-city settings become per-village settings.

Later parts will add village passes, overland travel and village life, which cover more of the old Cities add-ons.
