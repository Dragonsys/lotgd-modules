# Improbable Railway - Iron Horse

`improbable-island/modules/rail_ironhorse.php` · **Category:** Improbable Rail · **Version:** 2010-05-28 · **Author:** Sylvia Li
**Requires:** None declared; needs improbablehousing, iitems, worldmapen, staminasystem, rail_collector and the `rail/` helper folder
**Source:** lotgd-archivist/Improbable-Island

## Summary
The train itself. Players with a rail pass can board at station dwellings and travel between the Improbable Island outposts; First Class pass holders can also get off at any map square. It also hosts the stationmaster who swaps card hands containing a Joker for First Class passes. Tied to Improbable Island's housing, item and world map systems and to live-game dwelling IDs.

## What it does
- **Stations** are fixed dwelling rooms listed in `rail/lib.php` (one per outpost: AceHigh, Cyber City 404, Improbable Central, Kittania, NewHome, New Pittsburgh, Pleasantville, Squat Hole, plus two hidden stops). In a station room, a player holding any rail pass (`railpass`, `railpassfirst` or an active one) sees the train arrive and a "Board the train" link.
- **Boarding:** if the player has no active pass, the conductor punches one: a regular or First Class pass is converted to `railpass_active` / `railpassfirst_active` (the player chooses if they have both). An active pass lasts for the rest of the game day and is removed at the next new day. Boarding sets `hasridden` and raises `ironhorse-onboard` (used by `rail_luckydip` and `rail_surprise`). The carriage has its own chat ("Riding the Train").
- **Getting off:** pick any station. The player is removed from the dwelling they boarded at, their world map position and last city are set, and they are placed on the destination platform. There is a 1 in 200 chance each of being dropped instead at the hidden "Waystation" or "Subway Station", which heals the player to full (or, if already at full HP, gives +10% HP and 25,000 stamina).
- **First Class "Request Stop":** a form for X/Y map coordinates; if inside the world map size, the player is put at that square on the world map.
- **Stationmaster:** appears in a station room when the player's card hand (see `rail_collector`) holds the Joker and is worth at least one pass; the player can swap all cards for that many `railpassfirst` items.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| hasridden | Player has ridden the train | 0 |

## Hooks
- `improbablehousing_interior` – train arrival and stationmaster in station rooms.
- `newday` – removes yesterday's active passes.
- `moderate` – adds the "Riding the Train" commentary section to moderation.

Raises `ironhorse-onboard` (args `hid`, `rid`).

## Database & files
- Uses `modules/rail/lib.php`, `modules/improbablehousing/lib/lib.php` (house data get/set, sleeping and occupant cleanup), iitems item functions, worldmapen prefs (`worldXYZ`, `lastCity`, map size settings) and `modules/staminasystem/lib/lib.php` (`addstamina`). Commentary section `Riding the Train`.

## Notes
- Needs Improbable Island's improbablehousing, iitems, worldmapen and staminasystem; station house IDs are those of the live game. Not usable on stock core without rewriting.
- `requestfinish` uses `ereg_replace()`, removed in PHP 7, so the First Class stop fails on modern PHP.
- The "Request Stop" link is built with `rid=fromrid` (missing `$`), so the room id is wrong when returning from that page.
- On the hidden-stop bonus, the stamina gain sits inside the "already at full HP" branch, apparently by mistake.
- If `op=board` is reached with no pass at all, the code falls through to activating a First Class pass and gives `railpassfirst_active` without removing anything. It is only reachable through nav links (boarding is offered only to pass holders), so it is a sloppy fall-through rather than an exploit.
- The player's location string is set to "House: <name>, Room <n>" directly.
