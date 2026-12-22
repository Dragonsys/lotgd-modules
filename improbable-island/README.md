# Improbable Island modules

These 182 module pages cover the modules from [lotgd-archivist/Improbable-Island](https://github.com/lotgd-archivist/Improbable-Island), the source of the Improbable Island game by Dan Hall (CavemanJoe). They were not already in this repo, except for 2 dependencies; see below.

Improbable Island is a heavily changed LotGD 1.x fork with its own core, and most of these modules need that core and each other. They lean on:

- the Stamina system (`staminasystem` plus the core `lib/stamina/stamina.php`);
- the item systems, meaning the older `iitems` module and the later core item functions `give_item`, `has_item` and so on;
- Improbable Housing, the world map (`worldmapen`), city prefs (core `lib/cityprefs.php`) and medals;
- core hooks that stock 1.1.x never fires.

The Improbable Island core files are not in this repo, so **most of these modules will not run on a stock DragonPrime server without porting work**. I keep them here, apart from the main collection, so they do not get mixed up with modules meant for a stock server.

## Layout

- `modules/` holds the module files, with the same paths as in the Improbable-Island repo. Each module's helper folder sits beside it (`modules/<name>/`). `modules/rail/` is a shared helper for the `rail_*` modules.
- `modules/backup/` has the 2 modules that only existed as older copies in the repo's backup folder (mountaccessories, mountaccessoriesstamina).
- `lib/staminacorecombat.php` was in the repo's `lib/` folder. It only works as a module once it is moved to `modules/`.
- `modules/cityprefs.php` and `modules/worldmapen.php` (with their folders) are Improbable Island's own versions of two modules the main collection already has in `../classic-lotgd/`. They are included because many of these modules use them. Do not install both versions on one server.
- `modules/worldmapwn/` contains about 3,500 map tile images.
- `docs/modules/<name>.md` has one page per module: what it does, settings, prefs, hooks, tables, what it needs beyond stock core, and bugs found in the source.
- [docs/SECURITY.md](docs/SECURITY.md) lists the most serious security and data-damage problems. Read it before you install anything from here.

## Closest to running on a stock server

Going by their pages, these modules need little or no change to run without the rest of Improbable Island. Check each page's Notes first.

- Standalone modules: [allhof](docs/modules/allhof.md), [bioextension](docs/modules/bioextension.md), [cakeordeath](docs/modules/cakeordeath.md), [clatter](docs/modules/clatter.md), [colourtest](docs/modules/colourtest.md), [combatbars](docs/modules/combatbars.md), [newhomemuseum](docs/modules/newhomemuseum.md), [nooblube](docs/modules/nooblube.md), [ranksystem](docs/modules/ranksystem.md), [ratemonster](docs/modules/ratemonster.md), [reqmultiplier](docs/modules/reqmultiplier.md), [rspmutant](docs/modules/rspmutant.md) and [rulesreminder](docs/modules/rulesreminder.md).
- Items: [iitems](docs/modules/iitems.md), [iitems_buffs](docs/modules/iitems_buffs.md), [iitems_crates_gypsy](docs/modules/iitems_crates_gypsy.md), [iitems_moduleprefs](docs/modules/iitems_moduleprefs.md) and [iitems_session_vars](docs/modules/iitems_session_vars.md).
- Implants: [implantchemicalpack](docs/modules/implantchemicalpack.md), [implantlaser](docs/modules/implantlaser.md) and [implantservoarms](docs/modules/implantservoarms.md).
- Pubs and their drinks: [pub_kittania](docs/modules/pub_kittania.md), [pub_kittania_drinks](docs/modules/pub_kittania_drinks.md), [pub_newpittsburgh](docs/modules/pub_newpittsburgh.md), [pub_newpittsburgh_drinks](docs/modules/pub_newpittsburgh_drinks.md), [pub_squathole](docs/modules/pub_squathole.md) and [pub_squathole_drinks](docs/modules/pub_squathole_drinks.md).

## Administrative

| Module | Summary |
|---|---|
| [Badnav Log](docs/modules/badnavlog.md) | A debugging aid meant to log each time a player hits badnav (the "page you were on is not allowed" screen). As written it does not work, and its uninstall drops the wrong table. |
| [Bug Tracker](docs/modules/bugtracker.md) | The start of a public bug tracker meant to replace petitions. Only the table creation exists; the page itself is fully commented out. Do not enable. |
| [Creature Description Tester](docs/modules/descriptioncheck.md) | A read-only staff page that lists every creature with its weapon, level, forest/graveyard flags and description, colour codes rendered. Useful for proofreading creature text; harmless. |
| [Default Preferences entries](docs/modules/defaultpreferences.md) | Sets a few account preferences once per player on their first new day: timestamps in commentary, email notification on new mail, and email for system mail. Small and harmless; runs on stock core. |
| [Donation Reminder](docs/modules/donationreminder.md) | Shows a one-time, long personal letter from the Improbable Island admin asking for donations to players who have loaded over 3,000 pages and never donated. The text is specific to Improbable Island and its admin, so it would need rewriting for another server. |
| [Forum Badge](docs/modules/forumbadge.md) | An image generator meant for forum signatures: `runmodule.php?module=forumbadge&acctid=N` draws a JPEG badge with a character's login, race, level and "Drive Kills". It is open to anonymous visitors and has an SQL injection, and its image files are missing, so it should not be enabled as is. |
| [HoF in All Villages](docs/modules/allhof.md) | Adds a "Hall o' Fame" link to every village except the capital, so players do not have to travel to the capital to see the Hall of Fame. |
| [Improbable Creature Admin Spreadsheet Thing](docs/modules/creatureadmin.md) | An internal staff tool that updates a creature from one pasted row of the Island team's creature spreadsheet. Only useful if you use the same spreadsheet layout and the creaturetargets/creatureaddon modules. |
| [Mechanical Turk](docs/modules/mechanicalturk.md) | A monster-submission system: players write up new creature ideas from the jungle (forest), and staff review them in the superuser grotto, rejecting them with a canned mail or accepting them for a donation-point reward. It uses only stock core features (it posts accepted monsters to core `creatures.php`), but it relies on the removed `mysql_*` API and has an XSS hole in the review page. |
| [Server Load - Per Page](docs/modules/serverloadperpage.md) | A profiling tool that records how long each script URL takes to generate and shows the averages in a table. It depends on a `footer-performance` hook that only Improbable Island's core fires, so on a stock 1.1.x server it would collect nothing. |
| [Server Performance Statistics](docs/modules/serverload.md) | Collects page-generation statistics by number of online players and by ten-minute time slice, and shows a public statistics page with CPU load, player counts and performance tables. It needs an Improbable Island core table and uses functions removed in PHP 7. |
| [Test Pattern](docs/modules/colourtest.md) | A superuser tool that prints a line of sample text in every colour code, so an admin can check that all colours are readable on the current template. |
| [Translations Convertor Thing](docs/modules/translationconvert.md) | An admin tool that lists every translation in the `translations` table whose text differs from the original, so the admin can copy the wording into the source files and stop relying on the translator. Runs on stock core. |

## Bio

| Module | Summary |
|---|---|
| [Bio Extension](docs/modules/bioextension.md) | A donator perk: players with enough donation points can write a long extended biography (with colour codes) and a link to their own web page, both shown on their bio. |
| [View My Bio](docs/modules/viewmybio.md) | Adds a "View my Bio" link under chat areas so players can check their own bio and come back. It uses Improbable Island's `commentaryoptions` hook and `buildcommentarylink()`, which stock 1.1.x does not have. |

## Classes

| Module | Summary |
|---|---|
| [Class - Wizard](docs/modules/class_wizard.md) | A specialty (code `WS`) for players with 5 or more dragon kills: they cast damaging spells in combat, paid from a daily energy pool and then from a non-refilling reserve. It is a reskin of Improbable Island's head-mounted laser implant and has several serious bugs. |

## Commentary

| Module | Summary |
|---|---|
| [AJAX Commentary](docs/modules/ajaxcommentary.md) | Live-updating chat: commentary areas refresh themselves every few seconds and new posts are sent without reloading the page. This copy is only the module half; it needs a core-level `ajaxcommentary.php` endpoint and `js/prototype.js`, neither of which is in this repo. |
| [The Fourth Wall](docs/modules/fourthwall.md) | An out-of-character chat room reachable from every village ("Location Four"). Small and runs on stock core; only the description text is Island-specific. |

## Commentary Commands

| Module | Summary |
|---|---|
| [Commentary Commands: Flavour Text](docs/modules/commentarycommands_flavour.md) | Adds joke and "look at" text commands to chat: typing certain words as a commentary command shows a private flavour message instead of posting. |

## Commentary Icons

| Module | Summary |
|---|---|
| [Commentary Icons: Armour](docs/modules/commentaryicons_armour.md) | Adds the poster's armour (as an icon if one exists, otherwise as text) to the mouseover info of each comment in Improbable Island's commentary system. |
| [Commentary Icons: Avatar and Physical Description](docs/modules/commentaryicons_physdesc.md) | Lets players write a short physical description of their character (up to 160 characters) that appears, with their avatar, in the mouseover of their comments. |
| [Commentary Icons: Avatars](docs/modules/commentaryicons_avatar.md) | Adds the poster's avatar picture to the mouseover of each comment, for players who have bought an avatar and had it validated through the `avatar` module. |
| [Commentary Icons: Custom Race](docs/modules/commentaryicons_customrace.md) | A Hunter's Lodge (donation points) purchase that lets a player set a custom race name shown on their comments, instead of their real race. It does not change game mechanics. On Improbable Island it was later replaced by `hunterslodge_customrace`. |
| [Commentary Icons: Donation](docs/modules/commentaryicons_donation.md) | Shows a "Site Supporter" icon on comments by players who have donated, in three tiers. |
| [Commentary Icons: Online Status](docs/modules/commentaryicons_online.md) | Meant to show whether each poster is offline, online or nearby. All of its logic is commented out, so it currently does nothing. |
| [Commentary Icons: Paranoia](docs/modules/commentaryicons_paranoia.md) | A prank module: while active, every comment in every chat area is displayed as "You're gonna die, <your name>." It makes chat unusable and is only meant for a short joke or test. |
| [Commentary Icons: Race](docs/modules/commentaryicons_race.md) | Shows a race-and-gender icon on each comment, with "Male/Female <race>" as hover text. |
| [Commentary Icons: Weapons](docs/modules/commentaryicons_weapon.md) | Adds the poster's weapon (as an icon if one exists, otherwise as text) to the mouseover info of each comment in Improbable Island's commentary system. Twin of `commentaryicons_armour`. |

## Council Offices

| Module | Summary |
|---|---|
| [Council Offices](docs/modules/counciloffices.md) | An unfinished parcel-delivery job board: a "Council Offices" link in every Outpost hands out a parcel for another Outpost and pays requisition (gold) on delivery. It still prints debug text and never checks that the parcel reached its destination, so it is not ready for a live server. |
| [Race:Human - Obtaining Loot in the Council Offices](docs/modules/human_loot.md) | A racial perk for Improbable Island's Human race: once a day, Humans can collect three free items (grenades, medkits, ration packs) from the Council Offices in NewHome. Needs the Island's races, city names and item system. |

## Emergency

| Module | Summary |
|---|---|
| [IItems - Emergency Dwelling Reconstructor](docs/modules/iitems_dwelling_reconstructor.md) | An admin/emergency item effect for rebuilding dwellings: using the `dwelling_reconstructor` item gives huge stamina, building toolboxes, 100 gems and no map encounters. Not meant for normal players. |

## Experimental

| Module | Summary |
|---|---|
| [Commentary Info](docs/modules/commentaryinfo.md) | The older, all-in-one version of Improbable Island's commentary icons: next to each chat line it shows the poster's online status, race, donator tier and weapon, and lets players "whisper" privately to someone in the same chat area. Later split into the `commentaryicons_*` modules. |
| [Extra Random Forest Encounters](docs/modules/extrarandom.md) | Makes forest and graveyard monster selection less repetitive by drawing from a per-player "bag" of all creatures of the player's level, so the same creature does not come up again until most of the others have. Experimental but small. |
| [Forest Chat](docs/modules/forestchat.md) | Adds a commentary area to the forest ("Jungle" on the Island) so players near the same city can chat. Small and runs on stock core. |
| [Special Comments](docs/modules/specialcomments.md) | Sells "Special Comments" in the Hunter's Lodge for donation points: anonymous commentary lines posted with `/special`, used for scene-setting and roleplay. It relies on Improbable Island's rewritten commentary system (`postcomment` with `commentline` and `info['gamecomment']`), so it will not work on stock 1.1.x without porting. |
| [Timed Combat](docs/modules/timedcombat.md) | A rhythm mini-game in combat: players who know the skill get a target of 4–7 seconds, and clicking the next fight action at exactly that interval doubles attack and defence. Mostly stock-compatible, but it expects two images and optionally the medals module. |
| [Timed Combat - Teach a Player](docs/modules/timedcombat_teach.md) | Lets a player who has a 4-chain in Timed Combat teach the skill to one other player per game day from that player's bio. Needs the timedcombat module and Improbable Island's commentaryinfo module (to know both players are in the same chat area). |
| [World Map Chat](docs/modules/worldmapchat.md) | An early version of chat on world map squares. The hook handler is now empty (its code is commented out), and worldmapen itself shows map chat, so this module adds nothing. |

## Forest Specials

| Module | Summary |
|---|---|
| [The RSP Mutant](docs/modules/rspmutant.md) | A forest event where a three-armed Mutant challenges the player to rock-paper-scissors for gold. It is the classic "RSP Gnome" event rewritten for Improbable Island and runs on stock core. |

## Game Balancing

| Module | Summary |
|---|---|
| [Fine-Tune Game Balance Adjuster](docs/modules/finetune.md) | Sets a single multiplier for healer prices. Tiny, harmless, and should work on stock core, which offers the `healmultiply` hook in the healer. |

## General

| Module | Summary |
|---|---|
| [City Preferences Addon (Improbable Island version)](docs/modules/cityprefs.md) | Gives each town an id in a `cityprefs` table so other modules can store per-city preferences (`prefs-city`, object type `city`). This is Improbable Island's copy of the module in the main collection. Its helper functions were moved into Improbable Island core (`lib/cityprefs.php`, not in this repository), so it will not load on stock 1.1.x unless that file is supplied or `cityprefs/lib.php` is restored from the main collection. |
| [Combat Bars](docs/modules/combatbars.md) | Shows graphical health bars for the player, companions and enemies during combat, with the hitpoint number shown as "nixie tube" digit images. |
| [Equipment Shop - GP Professions Bridge](docs/modules/es_bridge_gp.md) | A compatibility shim between Eth's Equipment Shop and the GP Professions pack store: when a player buys or wears a weapon or armour from the GP store, it removes the Equipment Shop item they had so the two systems do not stack. A community module, not Island-specific. |
| [Improbable Stuff](docs/modules/improbablestuff.md) | Improbable Island's early consumable-item system: counts of 13 item types (medkits, grenades, teleporters, ration packs and so on) are kept as module prefs and used from the village, jungle (forest), world map, fights and the graveyard. This module only handles using items; they are sold or given by other modules (e.g. improbablestufftrading/gifting). It predates the later iitems system. Several items call II modules (staminasystem, staminafood, smoking, worldmapen), so on a stock server only the medkits, grenades, teleporter and kitten card would work. |
| [Kintian Date](docs/modules/date.md) | An unfinished in-game calendar (42-day months, 8-month years) that advances once per game day. It displays nothing and, because of a bug, the day never advances, so it has no practical use. |
| [Noob Lube](docs/modules/nooblube.md) | A safety net for new players: when a low-level player with no dragon kills is killed in a fight, their favour is topped up so they can buy their way back to life at once. Small and almost stock-compatible, but it calls Improbable Island's `tutor_talk()` function. |
| [Rank System](docs/modules/ranksystem.md) | Lets players choose a difficulty rank for each dragon-kill run ("Drive Kill" on Improbable Island). Higher ranks make monsters much stronger and gems rarer; the number of kills at each rank shows in the player's bio. It uses only stock hooks and would run on a stock server with the flavour text changed. |
| [Smoking](docs/modules/smoking.md) | Lets players "have a smoke" from the jungle (forest) or outpost (village), spending one gem (cigarettes on Improbable Island) for a temporary combat buff, at the cost of building an addiction that brings withdrawal penalties. It uses only stock functions and would run on a stock server. |

## Housing

| Module | Summary |
|---|---|
| [Improbable Housing](docs/modules/improbablehousing.md) | Improbable Island's "Dwellings": players buy a land stake, plant it on a world-map square and build a house together by spending stamina, wood and stone. Finished houses have rooms with chat, locks and keys, decorating jobs and sleeping spaces that give extra stamina at the next new day. This is deeply tied to Improbable Island's map, item and stamina systems and to II core item functions, so it will not run on a stock server. |
| [Improbable Housing: Furniture Shop](docs/modules/improbablehousing_furnitureshop.md) | Cadfael's Furniture: a shop in Improbable Central that sells sleeping furniture for Improbable Housing dwellings and lets players rename and re-describe the furniture. Placed furniture turns a dwelling sleep slot into a better one. It only works with improbablehousing and Improbable Island's item functions. |
| [Improbable Housing: Memento Support](docs/modules/improbablehousing_mementos.md) | A donator feature for Improbable Housing: a player who created "Mementos" (custom gift items) can buy extra text that appears when someone carrying that memento enters a particular dwelling room. Paid for with supporter (donation) points. It only works with improbablehousing and Improbable Island's memento/item system. |
| [Improbable Housing: Secret Rooms](docs/modules/improbablehousing_secretrooms.md) | A donator feature for Improbable Housing: dwelling owners spend supporter points to add a hidden room that has no nav link and is entered by typing a trigger phrase (in capitals) into the room's chat. Needs improbablehousing and the `commentarycommand` hook from Improbable Island's commentary code, which stock core lacks. |
| [Improbable Housing: Teleportation Beacons](docs/modules/improbablehousing_teleportbeacon.md) | Lets a dwelling owner crowd-fund a Teleportation Beacon; while it has fuel, players using a One-Shot Teleporter can jump straight to that dwelling's entrance. Anyone can donate cigarettes (gems) towards the beacon and its daily fuel. Needs improbablehousing and the oneshotteleporter module. |

## IItems

| Module | Summary |
|---|---|
| [IItems](docs/modules/iitems.md) | Improbable Island's first (2009) inventory system: a table of item definitions, a per-player inventory stored in a module pref, an inventory page, item use in and out of fights, and a superuser item editor. Many `iitems_*` modules extend it through hooks. It needs only stock hooks and could run on stock core, but later II code moved to a core item system (`has_item`, `give_item`, `items_player` table) and several modules in this batch mix the two. |
| [IItems - Buffs](docs/modules/iitems_buffs.md) | Extension for the `iitems` module: lets an item definition apply a standard LotGD buff when the item is used, with no extra code. |
| [IItems - Catcher Script](docs/modules/iitems_catcher.md) | Hard-coded effects for specific IItems that the generic item properties cannot express: ZAP grenade, nicotine gum, one-shot teleporter, energy drink, monster repellent spray, improbability bomb and crate sniffer. Only useful on an Improbable Island setup with those item definitions. |
| [IItems - Crate Drop Gypsy Integration](docs/modules/iitems_crates_gypsy.md) | Lets players buy a list of every supply crate location from the gypsy (II's "Comms Hut" old man). |
| [IItems - Crate Locator](docs/modules/iitems_cratelocator.md) | Gives the `cratelocator` IItem its effect: it tells the player how many supply crates are within 5 squares. |
| [IItems - Crates on World Map](docs/modules/iitemcrates.md) | Scatters supply crates full of random IItems across the world map every game day (and extra ones when someone donates). Players who walk onto a crate's square get its contents. |
| [IItems - eBoy's Trading Station](docs/modules/iitems_eboy_intelligent.md) | A player-driven item market in every outpost: eBoy buys and sells items, and prices follow stock levels and player count. This copy is half-converted from the old `iitems` module to II's later core item system and is not usable as it stands. |
| [IItems - eBoy's Trading Station Gypsy Integration](docs/modules/iitems_eboy_gypsy.md) | Lets players pay the gypsy to see eBoy's buy/sell prices and stock in every outpost, for trading between towns. In this copy it reads data that nothing writes any more, so it likely shows empty tables. |
| [IItems - Edible IItems](docs/modules/iitems_edibles.md) | Extension for `iitems` that makes food items affect the `staminafood` hunger system (fat, nutrition, fullness). |
| [IItems - Gifting Station](docs/modules/iitems_giftstation.md) | A village shop where players send giftable IItems to other players; gifts arrive at the recipient's next new day. As written it copies the item without taking it from the sender, so it duplicates items. |
| [IItems - ModulePrefs](docs/modules/iitems_moduleprefs.md) | Extension for `iitems` that lets an item set or increment any module pref when used, so items can work with modules that know nothing about IItems. |
| [IItems - Player Trading](docs/modules/iitems_trader.md) | Lets a player give a tradable item to another player from that player's bio page, with a trade history for moderators. Uses II's core item functions, not the old `iitems` module. |
| [IItems - Session Vars](docs/modules/iitems_session_vars.md) | Extension for `iitems` that lets an item change basic character values (gold, gems, experience, HP and so on) when used. |
| [IItems - Stamina](docs/modules/iitems_stamina.md) | Extension for `iitems` that adds or removes Stamina (from II's `staminasystem`) when an item is used. |
| [IItems - Test Extension](docs/modules/iitemstestextension.md) | A developer test module showing how to extend `iitems` through its hooks. Not meant for a live server. |
| [IItems - Weight and Mass](docs/modules/iitems_weightandmass.md) | Adds weight to IItems and capacity to carriers (backpacks, bandoliers). Overloaded carriers make stamina actions more expensive, and the inventory shows a load bar for each carrier. |
| [IItems - World Map Materials Gathering](docs/modules/iitems_world_map_gathering.md) | Lets players chop wood in forest squares and break stone in mountain squares on the world map, for building dwellings (`improbablehousing`). Each attempt costs stamina and can fail badly when the player is tired. |
| [IItems Meat System](docs/modules/iitems_meatsystem.md) | Lets trained players butcher monsters they kill into meat items and cook them for stamina and nutrition. Only active for players who have graduated Meat School (`meatsmith` pref, set by the `meatschool` module). |
| [IItems: Drop IItems on World Map](docs/modules/iitems_worldmapdrop.md) | Lets players drop IItems (typically logs and stone) on a world map square and anyone passing that square pick them up. As written it allows items to be duplicated. |

## Implants

| Module | Summary |
|---|---|
| [Implant - Chemical Pack](docs/modules/implantchemicalpack.md) | A specialty (II calls specialties "Implants") that charges up as the player takes damage and spends the charge on attack, defence and regeneration buffs in combat. Uses only stock specialty hooks and should run on a stock server with little or no change. |
| [Implant - Servo Arms](docs/modules/implantservoarms.md) | A battery-powered specialty (code `SR`) for players with 2+ dragon kills: two extra robotic arms that can be set to an offensive or defensive stance during fights. Uses only stock specialty hooks and should run on a stock server with little change. |
| [Implant - Skull-Mounted Laser](docs/modules/implantlaser.md) | A battery-powered specialty (code `HL`) for players with 5+ dragon kills: a head-mounted laser that deals extra damage every round while switched on, at an adjustable power level. Uses stock specialty hooks and could run on a stock server with little change. |
| [Implant - Sleep Suppression System](docs/modules/implantsleepsuppression.md) | An Improbable Island "Implant" (the island's name for a specialty) with no combat skills: it simply delays the point where the stamina bar runs into the Amber (tired) zone. It needs the Improbable Island staminasystem module and the II core that raises the `stamina-newday` hook. |
| [Implant - Spatial Awareness](docs/modules/implantspatialawareness.md) | A beginner combat "Implant" (specialty) in the classic LotGD style: skill levels give use points, and use points buy four combat abilities. It uses only stock specialty hooks and would run on a stock 1.1.x server with no changes (texts mention Requisition, II's name for gold). |
| [Implant - Tesla Frame](docs/modules/implantteslaframe.md) | An advanced combat "Implant" (specialty) for players with 8+ dragon kills: it charges up as fight rounds pass and can be discharged as a one-round damage shield that reflects the opponent's damage. Uses only stock specialty hooks, so it would run on stock 1.1.x core. |

## Improbable

| Module | Summary |
|---|---|
| [achievements System](docs/modules/achievements.md) | An unfinished stub for a per-player achievements list. It stores nothing useful and shows nothing to players; there is no reason to enable it. Improbable Island's working equivalent is the `medals` module. |
| [Basic Training](docs/modules/basictraining.md) | Improbable Island's new-player tutorial: Corporal Punishment, a shouting drill sergeant in NewHome, explains the game's stats, stamina, items, travel and the FailBoat. The text is written entirely for Improbable Island and would be wrong on any other server. |
| [Binary Puzzle Thing](docs/modules/binarypuzzle.md) | An unfinished prototype of a switch puzzle. Players toggle eight binary switches toward a goal number, but there is no win condition or reward. Not meant for live use. |
| [Building Hitpoints](docs/modules/buildinghitpoints.md) | An unfinished framework for giving Outpost buildings hitpoints that players could repair or reinforce. Only helper functions exist; nothing is visible in game. |
| [Donation-Driven Extended Play](docs/modules/donationextend.md) | Improbable Island's donation meter. Donations fill a "kitty" that drains over time; while it is above set thresholds, every player gets bonus Stamina at each new day. Needs the Island's staminasystem and a footer template with a PayPal slot. |
| [Equipment Buff Helper](docs/modules/eqbuffhelper.md) | Applies a permanent self-damage buff to players who wield two joke weapons from the Equipment Shop (item 80, Chainsaw-Chuks; items 86/87, SpiderKitty Launcher), and removes it otherwise. Only meaningful with the Island's Equipment Shop item ids. |
| [Improbable Stuff Gifting](docs/modules/improbablestuffgifting.md) | The Gift Exchange in Kittania: players send their improbablestuff consumables to another player, who receives them anonymously in a gift box at their next new day. Needs the improbablestuff module (whose item counts it moves); otherwise uses only stock features. |
| [Improbable Stuff Trading](docs/modules/improbablestufftrading.md) | eBoy's Trading Station: a market in every village that buys and sells the 13 improbablestuff consumables for gold (Requisition), with per-town stock and prices that are re-rolled each game day. Needs improbablestuff (item counts) and cityprefs (per-town prefs); otherwise it uses only stock features and could run on a stock server with those two modules. |
| [Lights Out](docs/modules/lights_out.md) | An unfinished "Lights Out" puzzle game playable from the village: a 3x3 grid of switches where each switch toggles itself and 2–4 other random lights; the goal is to turn all lights off. It is marked as playtesting in the code, takes no stake and pays nothing. It uses only stock features, but needs images that are not in the repo. |
| [medals System](docs/modules/medals.md) | A simple achievement-medal library: other modules call `medals_award_medal()` to give a player a named medal with an icon, and the medals are shown as a grid of icons on the player's bio page. Uses only stock core features and would run on a stock server, but the medal icons are not included. |
| [Mister Stern](docs/modules/misterstern.md) | A story subplot about Mister Stern, curator of the NewHome museum: after viewing enough exhibits the player is invited for tea and asked to collect one cultural relic from the council office of each of the seven race towns. Returning all seven gives 10 gems and a medal. Needs Improbable Island's newhomemuseum and counciloffices modules, its seven town names and its item system. |
| [Monster Ratings](docs/modules/ratemonster.md) | Asks players to rate the last monster they fought from 1 to 5, and gives admins a table of average ratings per creature. Players who rate 100 monsters get a one-time 1000 donator point bonus. Runs on stock core. |
| [Newbie FAQ (Rules Reminder that was)](docs/modules/newbfaq.md) | Improbable Island's new-player guide: players cannot chat until they have read a short "getting started" page with the four site rules, every village gets a FAQ link, and moderators can send a player a forced rules reminder. The text is entirely about Improbable Island, and the chat block relies on a `commentary_talkform` hook from II's commentary code; the FAQ and reminder parts would work on stock core with rewritten text. |
| [Newhome Museum](docs/modules/newhomemuseum.md) | A flavour-text museum in the NewHome village that tells Improbable Island backstory through exhibits. It has no game effect beyond counting how many exhibits a player has read. It is written for the Improbable Island setting but uses only stock functions. |
| [Onslaught](docs/modules/onslaught.md) | Improbable Island's outpost-siege system. Monsters build up outside every town over time; players lower the count by winning fights and can spend stamina reinforcing the town walls. If the monsters outnumber the wall hitpoints, the town is "breached" and players entering it are thrown straight into fights. It is tightly bound to Improbable Island's stamina system, city prefs and world map, and will not run on stock core without those. |
| [Proving Grounds](docs/modules/proveyourself.md) | The "Nightmare Court" in Pleasantville: a once-per-visit endurance fight against an unkillable Nightmare, scored by how much damage the player deals before falling. Scores go on a Hall of Fame list. Mostly stock code, but the Nightmare's behaviour comes from an Improbable Island AI script file that is not included. |
| [Requisition Multiplier](docs/modules/reqmultiplier.md) | A small helper that multiplies the gold (Requisition) monsters drop by a per-player factor for the rest of the day. Other modules raise the factor through a function; it resets at each new day. Stock-compatible. |
| [Rules Reminder](docs/modules/rulesreminder.md) | Shows the site rules ("Don't be a dick" and one more) to each player the first time they enter the forest, and again whenever an admin flags them for a reminder. Stock-compatible; the rules text is hard-coded Improbable Island wording. |
| [ScrapBots](docs/modules/scrapbots.md) | An unfinished test build of a robot-building minigame: players scavenge scrap, refine it into parts, build small robots, upgrade them, send them to fight or scavenge overnight, and battle other players' robot armies. The page is titled "ScrapBots testing" and still has debug links. It depends on Improbable Island's stamina system and will not parse on PHP 7+. Not suitable for a live server as is. |
| [Season Two Countdown](docs/modules/countdown.md) | A one-off maintenance switch Improbable Island used while taking the game down. In its current state it shows a "down for a couple of minutes" banner on every page and logs out every player except account 1. Do not activate it unless that is exactly what you want. |
| [Titans](docs/modules/titans.md) | Giant multiplayer monsters that spawn at the edge of the world map and walk towards an outpost. Many players can fight the same Titan at once; when it dies, Requisition is paid into the bank of everyone who damaged it. Needs worldmapen, the cityprefs table, the combatbars module for comrade health bars and the onslaught module's city `defences` pref. |
| [topoutput](docs/modules/topoutput.md) | A developer experiment that does nothing useful: it prints the text `!!!TOP!!!` at the top of every logged-in page. Do not enable it. |

## Improbable Labs

| Module | Summary |
|---|---|
| [Improbable Labs](docs/modules/labs.md) | A container page for experimental "Labs" content: it adds one district nav per Improbable Island town and shows whatever other modules attach to that town's labs hook. On its own it shows empty pages. It is hard-coded to Improbable Island's town names, but otherwise uses only stock features. |
| [Test Server Message](docs/modules/testservermessage.md) | Despite the name, this is a copy of the world map chat page ("Look around for other people"). It registers the wrong hook, so it never shows anything. |
| [Three-Door Shuffle](docs/modules/example.md) | A heavily commented tutorial module written for Improbable Island players learning to make modules. It is a placeholder game with joke text and is not meant to be enabled on a live server. |

## Improbable Rail

| Module | Summary |
|---|---|
| [Improbable Railway - Collector](docs/modules/rail_collector.md) | The card-collecting part of the Improbable Island Railway. Players who own a card case find old playing cards in certain player-built dwellings (and very rarely in the jungle); a hand of five or more cards is swapped for rail passes at the next new day. It depends entirely on Improbable Island's housing and item systems and on hard-coded dwelling IDs from the live game. |
| [Improbable Railway - Iron Horse](docs/modules/rail_ironhorse.md) | The train itself. Players with a rail pass can board at station dwellings and travel between the Improbable Island outposts; First Class pass holders can also get off at any map square. It also hosts the stationmaster who swaps card hands containing a Joker for First Class passes. Tied to Improbable Island's housing, item and world map systems and to live-game dwelling IDs. |
| [Improbable Railway - Lucky Dip](docs/modules/rail_luckydip.md) | A version of the classic Lucky Dip stall that sometimes rides the Improbable Island train. Players pay a little Requisition for a random small prize, including a rare chance at a rail playing card. |
| [Improbable Railway - Peddler](docs/modules/rail_peddler.md) | A shady peddler in the Grand Concourse dwelling who sells the leather card case needed to start collecting rail playing cards. A one-time purchase that opens up the rest of the rail card game. |
| [Improbable Railway - Surprise!](docs/modules/rail_surprise.md) | Random flavour events on the Improbable Island train, plus a rumour service from the card-case peddler that tells you which player owns a rail card you want. Small effects only; it exists to make the rail feature less repetitive. |

## Inn

| Module | Summary |
|---|---|
| [Improbable Bandit](docs/modules/improbablebandit.md) | A one-armed bandit slot machine in the inn that takes and pays out cigarettes (Improbable Island's name for gems). It uses only stock core features and would run on a stock 1.1.x server unchanged. |

## Inn Specials

| Module | Summary |
|---|---|
| [Pub Jokes](docs/modules/pubjokes.md) | An inn random event that shows one of eight old "a man walks into a bar" jokes featuring the barkeep. Pure flavour text with no game effect, and stock-compatible. |

## Insults

| Module | Summary |
|---|---|
| [Insult School](docs/modules/insultschool.md) | Cuthbert's Academy of Lingual Defence in Pleasantville: players pay gems to unlock the insults module's fight options and gold to train the insult stamina actions at boosted XP. Needs insults and the Improbable Island staminasystem. |
| [Insults System](docs/modules/insults.md) | Adds "Ronsen-Kiai" fight options: the player shouts a randomly generated insult (Coarse, Confusing or Classy) at the monster, costing stamina, with a random outcome from "you get smacked in the face" to "the foe stands stunned". Needs the Improbable Island staminasystem (actions and levels); players unlock it through insultschool. |

## Item support modules

| Module | Summary |
|---|---|
| [One Shot Teleporter](docs/modules/oneshotteleporter.md) | The landing page for Improbable Island's single-use teleporter item: it lets the player pick any valid town and moves them there. It has no hooks of its own and is apparently superseded by the same code in `iitems_catcher`. |

## Items

| Module | Summary |
|---|---|
| [Inventory Item Shop](docs/modules/iitems_invshop.md) | "The Luggage Hut" in Improbable Central, where players trade up their backpack and bandolier for bigger ones using gems (cigarettes). This copy calls functions that do not exist and would not run as is. |
| [Items - World Map Materials Gathering](docs/modules/items_world_map_gathering.md) | Lets players cut wood in forest squares and break stone on mountain squares of the world map, using suitable tools from their inventory and stamina. The wood and stone feed Improbable Housing construction. Tired players risk failing, and very tired players can be killed. Tied to Improbable Island's world map, item and stamina systems. |
| [Stamina-based Weight Penalty](docs/modules/items_weightpenalty.md) | Makes carrying too much weight cost stamina: when an inventory carrier (backpack, bandolier, etc.) is over its weight limit, every stamina action costs more in proportion. Small glue module for Improbable Island's item and stamina systems; not usable on stock core. |

## Lodge

| Module | Summary |
|---|---|
| [Emily Bundle](docs/modules/emilybundle.md) | A limited-stock Hunter's Lodge bundle from a 2010 Improbable Island fundraiser: for 2,500 donator points it unlocks permanent versions of several Lodge customisations and gives extra items. Tied to the Island's own Lodge modules and fundraising text; not useful elsewhere without rewriting. |
| [Hunter's Lodge: Avatar](docs/modules/hunterslodge_avatar.md) | Lets a player upload a small picture (max 100×100 px, 100 KB, .jpg or .png) that is shown on their bio page. On Improbable Island it is opened by using a Hunter's Lodge item; the upload check is weak, so review it before enabling. |
| [Referral Bonus](docs/modules/referral_bonus.md) | Meant to give a player's referrer donator points as the referred player keeps logging in. As written, it never pays out with the default settings. |

## Lodge IItems

| Module | Summary |
|---|---|
| [Hunter's Lodge: Custom Armour](docs/modules/hunterslodge_customarmour.md) | Lets a player give their armour a custom name of up to 25 characters, kept across armour purchases and new days. Opened by using a Hunter's Lodge item (`hunterslodge_customarmour`, or `_permanent` for unlimited use). |
| [Hunter's Lodge: Custom Colours](docs/modules/hunterslodge_customcolours.md) | Lets a player recolour their character name with colour codes (same letters, max 30 characters including codes). Opened by using a Hunter's Lodge item (`hunterslodge_customcolours`, or `_permanent`). |
| [Hunter's Lodge: Custom Race](docs/modules/hunterslodge_customrace.md) | Lets a player set a custom race name (up to 25 characters) that appears as the mouseover of a special race icon next to their commentary posts. The actual race is unchanged. Tied to the Island's commentary icons. |
| [Hunter's Lodge: Custom Title](docs/modules/hunterslodge_customtitle.md) | Lets a player set a custom title (with colour codes) in front of their name. Opened by using a Hunter's Lodge item (`hunterslodge_customtitle`, or `_permanent`). |
| [Hunter's Lodge: Named Mount](docs/modules/hunterslodge_namedmount.md) | A Lodge item that lets a player give their mount a personal name, shown as "Name the Mount Type" in the stables and on their bio. |
| [IItems - Hunter's Lodge replacement](docs/modules/iitems_hunterslodge.md) | Replaces the stock Hunter's Lodge with an item shop where players spend donation ("Supporter") points on Lodge items, plus a referral page and a superuser sales report. Tied to II's core item functions and partly mid-conversion. |
| [Permanent Account (IItemized version)](docs/modules/hunterslodge_permanentaccount.md) | Protects characters that own the `hunterslodge_permanentaccount` Lodge item from being deleted by the inactive-account cleanup. Tiny module, tied to II's item tables. |
| [Permanent Account (IItemized version)](docs/modules/permanentaccount.md) | Records that a player has used the Hunter's Lodge "Permanent Account" item. It only sets a flag; whatever stops permanent accounts from expiring lives elsewhere. This is an older copy of `hunterslodge_permanentaccount`, which carries the same name. |

## Lodge Items

| Module | Summary |
|---|---|
| [Hunter's Lodge Health Insurance](docs/modules/hunterslodge_healthinsurance.md) | A Lodge item that gives free full healing at the healer while the player holds the certificate. Small and self-contained, but depends on II's core item functions. |
| [Hunter's Lodge: Custom Weapon](docs/modules/hunterslodge_customweapon.md) | Lets a player who owns a "Custom Weapon" Lodge item give their weapon a name of their own (up to 25 characters), which then sticks across new days and weapon purchases. Built for Improbable Island's donation-funded Hunter's Lodge; it does not run on stock core without the II item functions. |

## Map

| Module | Summary |
|---|---|
| [Map Chat Tents Test](docs/modules/mapchat.md) | An unfinished test of "tents": chat areas placed on world-map squares. Only the display part exists; there is no way in the game to place a tent. Needs worldmapen. Not useful as-is. |
| [Specific Map Location](docs/modules/specificmaplocation.md) | A one-off "Cig Rush" treasure hunt: ten boxes of cigarettes (gems) are hidden at fixed world map coordinates, and the first player to step on each square gets 100 gems. It needs the worldmapen module; apart from that it uses only stock functions. |
| [World Map (Improbable Island version)](docs/modules/worldmapen.md) | A grid world map between towns: players leave a town through the gate and walk square by square across terrain to other towns, meeting monsters and events on the way. This is Improbable Island's 0.9x version (Roland Lichti's split-file rewrite plus Dan Hall's changes); the main collection has the older single-file 0.8c `modules/worldmapen.php`. The II version adds Stamina-based travel costs, per-mount encounter rates and fuel, map-square chat, a screen-reader text mode and the `worldnav` hook used by many II modules. It always calls the Stamina library when moving, so it needs Improbable Island's Stamina system, and it links to II's `inventory.php`. |
| [World Map Rally](docs/modules/hundredpointrally.md) | A race across the World Map: players pay cigarettes (gems) to enter, then must visit 50 coordinates in order and 50 more in any order; the first to finish wins the jackpot. Tied to the Island's world map and to Cyber City 404, and it needs a manual push to start the first rally. |

## Mementos

| Module | Summary |
|---|---|
| [Mementos: Feelgood Attributes](docs/modules/mementos_feelgood.md) | Lets a player attach a flattering "attribute" (such as "Witty Wordsmith" or "Gracious Host") to a Memento they designed; anyone carrying copies of that memento from other players gets those attributes listed as "Awesome Things About This Player" on their bio. Purely cosmetic. Needs Improbable Island's mementos module (not in this repo) and item system. |

## Mount Accessories

| Module | Summary |
|---|---|
| [Iitems: Mount Accessories](docs/modules/iitems_mountaccessories.md) | Sells IItems that attach to the player's mount (shown in a "Mount" carrier in the inventory) from the stables, and refunds part of their price when the mount changes. The purchase step never charges the player. |
| [Mount Accessories - Core](docs/modules/mountaccessories.md) | An older (backup) copy of Improbable Island's mount accessories system: admins define add-ons for specific mounts (with gold/gem prices, extra turns and a combat buff), and players buy them in the stables. Accessories are lost when the mount is sold or replaced. It uses only stock core hooks and would mostly run on a stock server, but this copy sits in `modules/backup/` and its include path expects `modules/mountaccessories/lib.php`, so the files must be moved before it can load. Improbable Island later replaced it with iitems_mountaccessories. |
| [Mount Accessories - Stamina System Integration](docs/modules/mountaccessoriesstamina.md) | An older (backup) add-on for mountaccessories meant to let a mount accessory also apply staminasystem buffs (cheaper or more rewarding actions). As written it does not work: it reads the wrong variable and listens on a misnamed hook. Needs mountaccessories (also a backup copy) and the Improbable Island staminasystem. |

## OOP

| Module | Summary |
|---|---|
| [Oop Monsters](docs/modules/oop_monster.md) | An empty stub. It registers a superuser hook that does nothing and has an empty run function. There is no reason to enable it. |

## parse

| Module | Summary |
|---|---|
| [Parse Test](docs/modules/parsetest.md) | A developer test page that fetches a World Community Grid member statistics XML file and prints one value as debug output. Not useful on a live server. |

## Player-Owned Structures

| Module | Summary |
|---|---|
| [Tents](docs/modules/tents.md) | An unfinished start on player-placed tents on the world map. It creates a `structures` table but does nothing for players; the code that would show tents is commented out or empty. |

## PQcomp

| Module | Summary |
|---|---|
| [Maze Editor](docs/modules/mazeedit.md) | A visual editor for designing mazes for Lonny Luberts' Abandoned Castle module. Selected players draw an 11x13 maze tile by tile and get PHP code to paste into `abandoncastle.php`. This is the standard community module as shipped with Improbable Island (V1.42 with spelling changes by DaveS); it needs no Improbable Island code, but it has PHP 7/8 problems. |

## Pubs

| Module | Summary |
|---|---|
| [Booz](docs/modules/pub_squathole.md) | The pub of the Squat Hole outpost: a chat room with a bartender (Chlamydia) who sells drinks. This module is only the room and the menu framework; the drinks themselves are supplied by `pub_squathole_drinks` through hooks. It uses only stock functions apart from needing a location named "Squat Hole". |
| [Booz: Drinks](docs/modules/pub_squathole_drinks.md) | The drinks menu for Booz, the Squat Hole pub. Two cheap beers that give attack buffs. Robots get a crude joke instead of drinks. |
| [The Sunny Spot](docs/modules/pub_kittania.md) | The pub of the Kittania outpost: a chat room with a bartender (Miu-Miu) who sells drinks. This module is only the room and the menu framework; the drinks themselves are supplied by `pub_kittania_drinks` through hooks. It uses only stock functions apart from needing a location named "Kittania". |
| [The Sunny Spot: Drinks](docs/modules/pub_kittania_drinks.md) | The drinks menu for The Sunny Spot pub in Kittania. It adds two drinks that give short combat buffs, with different effects for KittyMorph players. Robots are refused service. |
| [Vigour Mortis](docs/modules/pub_newpittsburgh.md) | The pub of the New Pittsburgh outpost: a chat room with a bartender (George) who sells drinks. This module is only the room and the menu framework; the drinks themselves are supplied by `pub_newpittsburgh_drinks` through hooks. It uses only stock functions apart from needing a location named "New Pittsburgh". |
| [Vigour Mortis: Drinks](docs/modules/pub_newpittsburgh_drinks.md) | The drinks menu for the Vigour Mortis pub in New Pittsburgh. Three drinks give combat buffs; Zombies get a better version of one. Robots are refused service. |

## Quests

| Module | Summary |
|---|---|
| [Maiko's Pan](docs/modules/maikopan.md) | A short story quest in Kittania about Maiko's stolen frying pan. It is pure narrative: a few pages of text, ending with a congratulatory system mail and a free new day. It depends on Improbable Island's Watcher quest line, the Kittania pub and Maiko's cookery school (meatschool), so it only makes sense on Improbable Island. |
| [Quests: Rohit the Robot](docs/modules/quest_rohit.md) | The first two steps of an unfinished comic quest about a Robot ("Rohit") studying humans. The player gets one free cigarette (gem) and a dialogue; the story stops there. |
| [Stranger Intro](docs/modules/strangerintro.md) | A short scripted story scene in which a masked stranger confronts the player in the jungle, leaving them knocked out and waking in the hospital tent. It is part of Improbable Island's Watcher storyline and uses the DragonLeather template's images. |

## Races

| Module | Summary |
|---|---|
| [Race - Gobot](docs/modules/racegobot.md) | A playable race for veterans: Gobots (robots on tyres) hit hard and repair themselves but have weak defence and low charm, and can switch "power modes" mid-fight. Available from 7 dragon kills. Mostly stock race code, but it has a PHP 8 syntax error and some leftover bugs. |

## Req Gambling

| Module | Summary |
|---|---|
| [Clatter](docs/modules/clatter.md) | A pachinko-style gambling machine in the inn. Each play costs 20 gold ("Requisition") for one token, which can trigger chains of bonus coins; each coin landing in the centre pays back 20 gold. It is a text version; the images it expects are not included here. |
| [Clatter - Flash Version](docs/modules/clatterflash.md) | An unfinished Flash-animated version of the Clatter gambling machine. It has no link into the game and Flash no longer runs in browsers, so it is of historical interest only. |
| [Double or Quits](docs/modules/doubleorquits.md) | A double-or-nothing slot machine in the Squat Hole pub. Each play costs 20 Requisition (gold); a win can be cashed or gambled for double. Needs the Island's Squat Hole pub and a set of images that are not in this repo. |
| [Find The Brain](docs/modules/findthebrain.md) | A six-slot betting machine in the New Pittsburgh pub. The player bets 10 Requisition (gold) on any number of slots; one or more "brains" appear and each hit pays 50. Needs the Island's pub module and images not included in this repo. |
| [Mouse Racing](docs/modules/mouseracing.md) | A gold gambling machine in the Kittania pub: bet 10 gold on any of five mechanical mice, which race to a finish line; faster mice pay less, the slow purple mouse pays a growing jackpot. Needs the Improbable Island pub_kittania module for its hook and return link, plus race images not in the repo; otherwise it uses only stock features. |

## Shades

| Module | Summary |
|---|---|
| [Donator Point Resurrection](docs/modules/dpresurrect.md) | Lets a dead player spend donator points to be resurrected immediately from the graveyard (the Island's "FailBoat"). Small and works on stock core. |

## Social

| Module | Summary |
|---|---|
| [Asides](docs/modules/asides.md) | An abandoned draft that copies part of the `biochat` module. It does nothing visible and should not be enabled. |
| [Bio Chat](docs/modules/biochat.md) | Gives every player's bio page its own small chat area ("Natter feed") where others can leave messages, and shows players how many unread messages are on their own bio. |
| [Commentary Archive](docs/modules/commentaryarchive.md) | A donator perk that exports the whole commentary section the player is in as a standalone HTML page, for archiving role-play sessions. |
| [External Bio Link](docs/modules/extbio.md) | A public character biography page (`runmodule.php?module=extbio&char=<login or id>`) that can be linked from outside the game without logging in. It contains an SQL injection reachable by anonymous visitors and must be fixed before use. |
| [Stripped-Down Friends List](docs/modules/friends.md) | A popup that lists who is online, with their last-active time. Despite the name it has no friends list, and it registers no hooks, so nothing links to it unless another module or template does. |

## Stamina

| Module | Summary |
|---|---|
| [Expanded Stamina System - Core](docs/modules/staminasystem.md) | The module shell for Improbable Island's Stamina system, which replaces turns with a Stamina bar and per-action costs that drop as players level up each action. In this version almost all logic has moved into Improbable Island's core (`lib/stamina/stamina.php`, not in this repository), and the installer registers no hooks, so on a stock 1.1.x server it does nothing useful. Many other Improbable Island modules depend on it. |
| [Food for the Stamina System](docs/modules/staminafood.md) | Adds a café to each of Improbable Island's five outposts where players buy food for Stamina, track nutrition, fat and fullness, and sell meat items for Requisition (gold). It is tied to Improbable Island's outpost names, races, Stamina library and item functions (`has_item`, `has_item_quantity`, `delete_item`), so it does not run on stock 1.1.x without rework. |
| [Stamina System - Core Combat](docs/modules/staminacorecombat.md) | Ties forest fighting to the Stamina system: searching for monsters, fighting, running and taking damage cost Stamina, and low Stamina weakens or knocks out the player. In the Improbable Island repo this file sits in `lib/`, not `modules/`, so it is not loaded as a module unless it is moved to `modules/`. It needs the stamina functions from Improbable Island's core (`lib/stamina/stamina.php`). |
| [Stamina System - HOF](docs/modules/staminahof.md) | Adds an "Action Level Rankings" page to the Hall of Fame, ranking players by experience in each Stamina action (hunting, fighting, travelling, and so on). Needs the Stamina system's action data and `get_default_action_list()` from Improbable Island core. |
| [Stamina System - Mounts](docs/modules/staminamounts.md) | Lets each mount carry up to ten Stamina buffs (cheaper or more rewarding actions) that are applied when the mount is bought or sold and at every new day. Needs `apply_stamina_buff()` from Improbable Island's Stamina library. |
| [Stamina Test Module](docs/modules/staminatest.md) | A developer test page for the Stamina system: install a dummy action, process it, apply buffs, run a Stamina new day or dragon kill. Not meant for a live server. |

## Stat Display

| Module | Summary |
|---|---|
| [Tips](docs/modules/tips.md) | Shows one fixed hint in the stats panel: "Have a good look around the Museum - there's more there than meets the eye." Runs on stock core, but the hint is specific to Improbable Island. |

## The Watcher

| Module | Summary |
|---|---|
| [Watcher Quests](docs/modules/watcher_quests.md) | A short chain of story scenes about The Watcher, Improbable Island's game-master character, triggered as the player progresses. It is Improbable Island lore (outposts, cigarettes, the FailBoat) and mails from a hard-coded account id. |

## Time and Weather

| Module | Summary |
|---|---|
| [Common Ground: Time-dependant Flavour Text](docs/modules/commontimetext.md) | Replaces the description of Common Ground (Improbable Island's gardens) with text that changes with the game time of day. |
| [Time and Weather](docs/modules/timeandweather.md) | Keeps a server-wide weather state (1 = clear/hot to 7 = storm) that changes every 20 real minutes, shows it in the stats panel, and darkens or adds rain graphics to the page. The weather logic works on stock core; the graphics need Improbable Island's template markers and session fields. |
| [Time and Weather: Outposts](docs/modules/timeandweather_outposts.md) | Replaces the village clock line with a description of the current time of day and weather, written separately for each of Improbable Island's eight outposts. It only works for those outpost names and needs the timeandweather module. |

## Travel Specials

| Module | Summary |
|---|---|
| [Get Improbable Stuff](docs/modules/getimprobablestuff.md) | A forest and travel special event in which the player finds one of Improbable Island's consumable items, or a supply crate with several. It only adds to the item counters of the old `improbablestuff` module, so it is useless without that module. |

## Village

| Module | Summary |
|---|---|
| [Cake Or Death](docs/modules/cakeordeath.md) | A joke stall in the AceHigh outpost that hands out free cake. A global counter decides who gets the poisoned slice: every 100th cake (by default) is "FailCake". |
| [Meat School](docs/modules/meatschool.md) | Maiko's Cookery Academy in Kittania: the first visit teaches the player to butcher and cook monster meat (unlocking the meatsystem), and later visits sell lessons that train the "Cleaning the Carcass" and "Cooking" stamina actions at boosted XP. Needs the Improbable Island staminasystem and meatsystem modules. |
| [Turret Defense](docs/modules/turretdefense.md) | A community add-on for Improbable Island's monster sieges: players donate Cobblestones (World Community Grid points from wcgpoints) to their outpost's ammunition supply, then man the turrets to shoot at the besieging horde. It needs the onslaught, wcgpoints, cityprefs and Stamina modules, and parts of it are unfinished. |
| [Vending Machine](docs/modules/vendingmachine.md) | A community-written gamble: a battered vending machine in one outpost where players pay Requisition (gold) for random results. It was built from a tutorial example module and is largely broken: most of its buttons link to a module called `example`. Not ready for use. |

## WCG Points

| Module | Summary |
|---|---|
| [Cobblestone Cottage - Give Stamina at New Day](docs/modules/wcgpoints_newdaystamina.md) | A Cobblestone Cottage feature: whenever World Community Grid reports new points for a player, they get extra Stamina at each new day for the next five game days. Needs wcgpoints and Improbable Island's Stamina system. |
| [Cobblestone Cottage - Supporter Points](docs/modules/wcgpoints_supporterpoints.md) | Rewards World Community Grid participation with donation (Supporter) points: a one-time bonus after 24 hours of WCG run time, then 5 points each time WCG reports new points. Needs wcgpoints. |
| [Cobblestone Cottage - World Community Grid Points Integration](docs/modules/wcgpoints.md) | Links a player's World Community Grid (WCG) volunteer-computing account to the game: WCG points become "Cobblestones" that other modules let players spend. It calls the WCG website on every new day; the old `verifyMember.do` HTTP endpoint it uses may no longer exist, so check before enabling. |

## World Map

| Module | Summary |
|---|---|
| [World Map (worldmapwn)](docs/modules/worldmapwn.md) | An unfinished rewrite of the world map (by Cousjava, 2012) using a hex grid and Battle for Wesnoth terrain graphics and map files, meant to replace worldmapen. It is a work in progress: the map file reader is broken, so travel does not work. It needs the Stamina system, the cityprefs table and Improbable Island core's `lib/cityprefs.php`. Not suitable for a live server. |

## License

Improbable Island's code is published under the Creative Commons Attribution-NonCommercial-ShareAlike 2.0 license, like LotGD itself. The modules keep their authors' credits as published.
