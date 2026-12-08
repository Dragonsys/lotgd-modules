# Improbable Housing

`improbable-island/modules/improbablehousing.php` · **Category:** Housing · **Version:** 2009-11-09 · **Author:** Dan Hall
**Requires:** None declared (needs worldmapen, iitems, staminasystem, daysave)
**Source:** lotgd-archivist/Improbable-Island

## Summary
Improbable Island's "Dwellings": players buy a land stake, plant it on a world-map square and build a house together by spending stamina, wood and stone. Finished houses have rooms with chat, locks and keys, decorating jobs and sleeping spaces that give extra stamina at the next new day. This is deeply tied to Improbable Island's map, item and stamina systems and to II core item functions, so it will not run on a stock server.

## What it does
**Suzie's Hardware** (village nav, only in the town "Improbable Central"):
- Buy a land claim stake for 100 gems (cigarettes), with a confirm step; only one stake at a time.
- Rent Masonry, Carpentry or Decorating toolboxes for 1 gem each. Toolboxes are taken back at the next new day.
- Costs are hard-coded in `run/landregistry.php` (`$stakecost`, `$toolcost`).

**World map** (`worldnav`):
- Lists dwellings on the current square with their exterior description and an Enter link (or "You cannot enter" if locked).
- With a stake in the inventory, on terrain other than River, Ocean or Swamp, and with fewer than 4 houses on the square, offers **Stake your claim!**. This creates an "Empty Plot" with an Initial Dwelling Construction job (100 x Carpentry with wood + carpentry toolbox, 25 x Masonry with stone + masonry toolbox).

**Building**:
- Every build sub-job consumes one material from the player's pack or the dwelling's materials store, plus the stamina action (Carpentry, Masonry). The player must be at full (green, 100%) stamina; carried-weight stamina buffs are suspended while working. Anyone who can enter can help.
- When all sub-jobs of a job are done, the completion effects apply (rename, new rooms, room size, new sleep slots).
- Owners/master-key holders can queue: **Increase room size** (20 Carpentry + 5 Masonry; adds a "Floor space" sleep slot worth 50,000 stamina) and **Add a new room** (70 Carpentry + 20 Masonry; branches off the current room).
- **Materials store**: anyone can drop wood/stone in; only owner/master keys can take it out.

**Inside a dwelling** (`op=interior`):
- Room description, links to rooms branching off this one (hidden/secret rooms only shown to key 100), sleeping spaces, lock controls, decorating and build jobs, occupant list and a per-room commentary area (`dwelling-<hid>-<rid>`; owners get moderation).
- **Decorating**: the owner writes a new room name/description (name under 55 chars) or exterior name/description (no colour codes in the name, no line breaks/bold/italics in the exterior text). Names change at once; descriptions need ceil(length/20) Decorating actions for a room, ceil(length/5) for the exterior, each needing a decorating toolbox and full stamina.
- **Keys** (cost in gems): Front Door 5, Access 5, Control 10, Deadbolt 30, Master 50 (owner only). Key levels: access 10, control 20, deadbolt 30, master/owner 100. Keys cannot be revoked. Optional system mail to the recipient.
- **Locks**: whole dwelling lock (owner/master), room lock (control key+), deadbolt (deadbolt key+).
- **Sleeping**: claim a free sleep slot; the player gets a sleep screen with Log Out, New Day menu (via the `daysave` module) and Refresh. At the next `stamina-newday` the slot's stamina (e.g. 50,000) is added if they still occupy it. Owners can kick sleepers out.
- Leaving returns the player to their world-map square.

**Error/repair pages**: `op=error` shows diagnostic text and, to the owner (or acctid 1), the raw legacy data and a "Reboot this Dwelling" link that resets it to an empty plot and gives a `dwelling_reconstructor` item.

## Settings
None (costs, 4 houses per square, etc. are hard-coded).

## Player preferences
| Preference | Description | Default |
|---|---|---|
| sleepingat | Serialized house/room/slot where the player is sleeping | nowhere |
| superuser | Debugger/superuser who can wander into any house and room | 0 |

## Hooks
- `worldnav` – nearby dwellings and the stake-claim link.
- `village` – Suzie's Hardware in Improbable Central.
- `newday` – removes rented toolboxes.
- `stamina-newday` – grants the sleep-slot stamina bonus.

The module raises `improbablehousing_interior` (used by furnitureshop, mementos, secretrooms, teleportbeacon and the rail_* modules) and `improbablehousing_sleepslot`.

## Database & files
- Creates tables `buildings` (hid, ownedby, location), `building_prefs` (hid, pref, value), `rooms` (hid, rid), `room_prefs` (hid, rid, pref, value), plus the legacy `improbabledwellings` (id, ownedby, location, serialized data), which is still written on stake-claim and read by the error page.
- Installs staminasystem actions Masonry, Carpentry and Decorating (class Building).
- Helpers: `improbablehousing/lib/lib.php` (data load/save, access checks, nav builders), `improbablehousing/dohook/*.php` (one file per hook), `improbablehousing/run/*.php` (one file per `op`).
- Uses data-cache keys `housing/housing_location_<loc>` and `playernames/playername_<acctid>`.

## Notes
- Needs II modules worldmapen (`worldXYZ`, `worldmapen_getTerrain`), iitems (`iitems_has_item`), staminasystem (`process_action`, `get_stamina`, `addstamina`, stamina buffs) and daysave (not included in this repo), plus II core functions not in this repo: `give_item`, `has_item`, `use_item`, `delete_all_items_of_type`, `give_multiple_items`, `has_item_quantity`, `get_item_setting`, `load_inventory`, `previewfield_countup`, `fadebar` (`lib/bars.php`), and the `stamina-newday` hook. Items `housing_stake`, `toolbox_*`, `wood`, `stone` must exist.
- **PHP compatibility:** `run/build.php` uses `break` outside any loop/switch (lines 23 and 65), which is a compile-time fatal error on PHP 7+, so building is broken there. `run/stakeclaim.php` uses `mysql_insert_id()` (removed in PHP 7).
- `run/stakeclaim.php` checks the 4-houses limit with `$loc` before `$loc` is set, so the "someone nicked your spot" re-check does not work.
- Stake-claim inserts the player's name into SQL without escaping; a name with an apostrophe breaks the insert.
- In `run/store.php` the "give half"/"take half" options do not work: `$givehalf`/`$takehalf` are never set (the `givehalf`/`takehalf` values are overwritten by `giveall`/`takeall`), so they move a single item.
- Lock, key, kick-out and decorate actions are only offered to the right key holders, but the run files do not re-check key level; they rely on nav flow.
- `run/cheat.php` (free stamina, blank house) is still present; its nav is commented out, so it is not reachable through normal navigation.
- The error page writes the raw legacy data into a textarea without escaping.
- `improbablehousing_itemlinks()` and links to `op=useitem`/`op=pickupitem` refer to run files that do not exist (unfinished furniture code, not called).
- `run/gather.php` is an empty, deprecated stub (gathering moved to items_world_map_gathering).
