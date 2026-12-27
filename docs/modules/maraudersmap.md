# The Marauder's Map

`classic-lotgd/maraudersmap.php` · **Category:** Village · **Version:** 1.0.4 · **Author:** MarcTheSlayer, event code by Sixf00t4
**Requires:** None
**Source:** maraudersmap_v1.0.4.zip from dragonprime-reborn.ca

## Summary
A single, server-wide magic map (based on the Harry Potter one) that one player at a time can own. The owner gets "secret tunnel" links between places that the admin sets up, plus an escape route out of the Shades. The map is found, lost and stolen through random events and PvP.

## Resurrection compatibility
**Not planned for conversion.** It is based on the Harry Potter map, and a single owner at a time holds it for the whole server, which is a poor fit for this game.

## What it does
- **Finding / losing the map:** random events in the forest, village, inn, gardens and optionally travel, beach, amusement park, cellar and dark alley (one chance setting each). When the event fires:
  - If the player owns the map, they lose it (forest/travel: also -2 turns if they have them; gardens: -1 turn; inn: only if `drinks` drunkenness > 50). The map is dropped in the player's current city and the loss goes in the news.
  - If nobody owns it and the player is in the city where it was lost (`maploc`), they find it and become the owner (cellar: costs all gold on hand, nothing if they have none).
  - Otherwise a flavour outcome: village -5 charm; gardens full heal; beach -10% hitpoints; others text only.
  - Players who are still PvP-immune by age/DK/experience, or who have opted out of PvP through `pvpimmunity`, are sent to a "too young / not in PvP" page instead.
- **PvP:** killing the owner in PvP takes the map (`pvpwin`). An owner who loses a PvP fight gives it to the attacker (`pvploss`).
- **Tunnels:** the admin defines tunnels in the grotto editor. Each tunnel has two ends: a core file or module (e.g. `inn`, `gypsy`, `forest`), the city it is in, and an optional query string to match (e.g. `op=converse`). When the owner is at one end (in the right city, with no special event running), a "Use map" nav appears that moves them to the other end and changes their location to that end's city. Two example tunnels are created on install (Inn ↔ Gypsy, Veterans' Club ↔ Forest).
- **Limited uses:** if `maxuses` > 0, each tunnel use counts against the current owner. When the ink runs out the player can throw the map away (it goes back to the lost pile), or keep it if the Hunter's Lodge refill is enabled. The Lodge sells `lodgeuses` extra uses (default 50) for `cost` donation points (default 20).
- **Shades tunnel:** if `shadeuse` is on, a dead owner sees "Use Map" at Ramius' favour menu. It takes 5 gems if they have them, then resurrects them at full HP in the capital. Limited to `shadeuses` times per owner (0 = unlimited).
- **Daily check (`newday-runonce`):** the owner loses the map if they haven't logged in for `expdays` (default 3 days). If the owner is offline, a "rumour" news line says they have the map.
- **Grotto editor:** players with `SU_EDIT_MOUNTS` get "Marauder's Map Editor" in the grotto to add, edit and delete tunnels. Saving rebuilds the module's `footer-*` hooks. `SU_DEVELOPER` also gets test links (recreate hooks, delete all, load examples, toggle own alive/dead) and a "Leave Map Event" link on the events.

## Settings
| Setting | Description | Default |
|---|---|---|
| mapname | Name of the map | `` `3Marauder's Map`0 `` |
| mapowner | Acctid of current owner | (none) |
| expdays | Taken from player after being logged out for | 3 days |
| maxuses | Max uses per owner (0 = unlimited) | 0 |
| maxused | Uses so far by current owner | 0 |
| maploc | City the map is lost in | capital |
| cost | Lodge points to buy more uses | 20 |
| lodgeuses | Uses per Lodge purchase (0 disables the Lodge) | 50 |
| shadeuse | Enable the Shades escape tunnel | 1 |
| shadeuses | Max Shades escapes per owner (0 = unlimited) | 4 |
| shadeused | Shades escapes so far by current owner | 0 |
| forest | Event chance in forest | 75 |
| village | Event chance in village | 25 |
| gardens | Event chance in gardens | 25 |
| inn | Event chance in inn | 25 |
| travel | Event chance in travel (needs `cities`) | 0 |
| beach | Event chance at beach (needs `beach`) | 0 |
| amusementpark | Event chance at amusement park | 0 |
| cellar | Event chance in cellar | 0 |
| darkalley | Event chance in dark alley | 0 |
| allprefs | Serialized tunnel data (view only, use the editor) | examples |
| modules | List of files/modules for the editor drop-downs, one per line | forest, gypsy, healer, inn, rock, stables, amusementpark, bakery, beach, heidi, jail, jeweler, library, oldchurch, oldhouse, petra |

## Player preferences
None.

## Hooks
- Event hooks `forest`, `village`, `travel`, `inn`, `gardens`, `beach`, `amusementpark`, `cellar`, `darkalley` – find/lose events, chance from the matching setting.
- `changesetting` – follows village renames in tunnel data and `maploc`. Adds or drops `ramiusfavors` when `shadeuse` changes.
- `delete_character` – frees the map if the owner is deleted.
- `newday-runonce` – expires inactive owners, posts "rumour" news.
- `pvpwin` / `pvploss` – transfers the map.
- `ramiusfavors` – Shades escape link for the owner.
- `lodge`, `lodge_incentives`, `pointsdesc` – Hunter's Lodge refill purchase and listing.
- `superuser` – editor link.
- `footer-<door>` – one hook added for each tunnel end's file/module. Shows the tunnel link.

## Database & files
- No tables. Tunnel data is a serialized array in the `allprefs` module setting.
- Helpers: `modules/maraudersmap/maraudersmap_run.php` (all pages: editor, tunnels, shades, lodge) and `maraudersmap_runevent.php` (events).

## Notes
- **Hardening:** the tunnel page (`op=footer<door>&sop=<n>&top=<m>`) and the editor never check ownership or superuser rights themselves. They depend on forced navigation offering the links only to the owner or a superuser.
- `newday-runonce` checks `get_module_pref('check_willing','pvpimmunity')` for whichever player triggers the run-once, not the owner. With `pvpimmunity` active, the map can be taken from an owner because of someone else's preference.
- In the `footer-*` handler, a tunnel with a query string overwrites `$count` (the tunnel count) with the number of query pairs, which can cut the tunnel loop short so some tunnel links don't appear.
- The Shades tunnel takes 5 gems only if the player has them, otherwise it is free.
- Small bugs: `$point[0]` typo in Lodge text when cost is 1; the beach event prints `$session['name']['armor']` (empty); the debuglog uses undefined `$expdays`; uninstall says "'template' Module Uninstalled"; the "unlimited" Lodge text can never show because `lodgeuses` is already checked to be > 0.
- The default (unknown-type) event text contains a crude joke ("Pedobear") that admins may want to remove.
- Tunnels should not point at superuser pages or the graveyard/shades. The editor's own help text warns about this.
