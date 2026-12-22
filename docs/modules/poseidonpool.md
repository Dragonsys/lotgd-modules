# Poseidon Pool

`classic-lotgd/poseidonpool/pool.php` · **Category:** Poseidon Pool · **Version:** 1.8 · **Author:** Arune - Kevin Hatfield (updated by Sichae)
**Requires:** None declared; the Bait Shop (`bait`) and Fishing Module (`fish`) need this module, and it installs as `pool`
**Source:** poseidon98.zip from the Wayback Machine (https://web.archive.org/web/20060211080446/http://dragonprime.net/users/khatfield/poseidon98.zip), dated 2005-11-22

## Summary
The hub of the Poseidon Pool pack: a foggy pool area in one chosen city with a commentary board, and the doorway to the Bait Shop and the Fishing Hole. On its own it is only a place to chat.

## What it does
- **Village**: adds a "Poseidon Pool" link under the village's gate nav, but only in the city named by the `poolloc` setting.
- **The pool page**: a short description of the dim, foggy water, then a commentary area (section `pool`, "Converse here", 10 lines per page) and the usual village nav.
- Players with **more than 1** dragon kill (2 or more) also get "Bait Shop" and "Fishing Hole" links, which go straight to the `bait` and `fish` modules. Players with fewer dragon kills only see the commentary.
- **Setting change**: if an admin renames the village, `poolloc` follows the new name when it held the old one.
- **Moderate**: the pool's commentary is listed as "Poseidon Pool" in the moderation menu.

## Settings
| Setting | Description | Default |
|---|---|---|
| poolloc | What city is the Poseidon Pool in? (location type) | the game's village name |

## Player preferences
None.

## Hooks
- `village`: the Poseidon Pool link, in the `poolloc` city only.
- `changesetting`: keeps `poolloc` in step when the village is renamed.
- `moderate`: registers the `pool` commentary section.

## Database & files
No tables. Commentary section `pool`.

## Notes
- **File name clash:** the module installs as `pool.php` and runs as `module=pool`, and its functions are all named `pool_*`, so it cannot be renamed. The archive already has a different module with the same file name, [Pool of Water](pool.md) (`classic-lotgd/pool.php`, a forest event by Robert). To keep both, this hub is stored as `classic-lotgd/poseidonpool/pool.php`, byte for byte as downloaded. A game can have only one of the two installed as `pool`.
- The Bait Shop and Fishing Module register a `pool` hook of their own, but this hub never calls it. Their links come from the two hard-coded `addnav` lines on the pool page, so those hook entries do nothing here. The hub's link needs 2 or more dragon kills, while the Bait Shop page describes its nav as for 1 or more.
- Written for the 0.9.8 core. It uses the old `$args['schemas']['gatenav']` from the village hook, the `LOCATION_FIELDS` constant for the setting default and the `location` setting type; a game that lacks any of these will not run it as is.
- The page text is not wrapped in translation schemas, although the header says "Translation Ready".
- `require_once("lib/http.php")` appears both at the top of the file and again inside `pool_run()`; the second is redundant. The `op` value is read but never used.
- The pack's download page lists `http://dragonprime.net/users/khatfield/poseidon98.zip`. The zip held `pool.php`, `bait.php` and `fish.php`; the last two are identical to the copies already archived.
