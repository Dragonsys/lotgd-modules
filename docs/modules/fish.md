# Fishing Module

`classic-lotgd/fish.php` · **Category:** Poseidon Pool · **Version:** 1.8 · **Author:** Arune - Kevin Hatfield (updated by Sichae)
**Requires:** None declared (needs the `bait` module and the [Poseidon Pool](poseidonpool.md) hub (installs as `pool`, archived at `classic-lotgd/poseidonpool/pool.php`) from the same pack)
**Source:** poseidon98.zip from dragonprime-reborn.ca

## Summary
The Fishing Hole at Poseidon Pool: players spend bait (worms or minnows) and fishing turns, both owned by the Bait Shop module, for random results ranging from gold and gems to permanent stat boosts, loss of all gold and gems, or death. Some outcomes are very generous permanent upgrades.

## What it does
- "Fishing Hole" nav in the Poseidon Pool (via the pool module's `pool` hook). The page shows the player's worms, minnows and fishing turns (all prefs of the `bait` module), a commentary area (section `fishing`), and links back to the pool and to the Bait Shop.
- Fishing turns are set daily by the bait module (`fishone` setting, only for players with 1+ DK). Each cast uses one bait and one fishing turn.
- **Cast Minnow** (1–40 roll): most results (about 20 of 40) are "came up empty" or lost bait. Others:
  - +200 gold; +250 gold but an extra turn lost; +1 gem; +2 gems; +3 worms (twice); +3 charm; -5 charm.
  - Boot (extra fishing turn lost); hook in hand -12 HP; snake bite -10 to 20 HP and no more fishing today; pole in the face -40 HP; lose all minnows.
  - Shiny gem: weapon renamed "Glowing …", +2 weapon damage, +1 defense, +10 HP (once; skipped if the weapon is already "Glowing").
  - +15 attack ("the gods are looking after you").
  - Fall in the water: HP set to 1, all gold and gems lost, no more fishing today.
  - Line round the neck: the player dies (news item) and goes to the graveyard.
- **Cast Worm** (1–35 roll): about 26 of 35 are empty or lost bait. Others:
  - +3 gems; +15 minnows and +2 gems; -10 charm.
  - +10 defense (text says "today", but it is permanent).
  - Gleaming crystal: weapon renamed "Crystalized …", +3 weapon damage, +15 attack, +15 defense, +20 HP (once).
  - Chisel: armor renamed "Modified …", +5 defense, +5 charm (once).
  - Huge fish: if attack < 40 the player drowns (dies), otherwise HP set to 1.
  - Robbed: HP set to 1, all gold and gems lost.

## Settings
None (bait costs and daily fishing turns are settings of the bait module).

## Player preferences
None (uses `worms`, `minnows`, `fishturn` prefs of the bait module).

## Hooks
- `pool`: adds the Fishing Hole nav.
- `moderate`: registers the `fishing` commentary section for moderation.

## Database & files
No tables. Commentary section `fishing`. A commented-out reference to `images/fishing.jpg` (not shipped).

## Notes
- Attack, defense and weapon damage bonuses are permanent changes to the base stats, not buffs, and are not reset on a dragon kill. The "Crystalized" result alone gives +15 attack and +15 defense; the minnow +15 attack result can repeat.
- Uses `$session[user][weapon]` / `$session[user][armor]` with a bare constant `user`; on PHP 8 this is a fatal "undefined constant" error, so those three outcomes crash.
- `check2()` (worm fishing) calls `page_footer()` itself before `fish_run()` adds the commentary and calls `page_footer()` again.
- The drowning outcome (worms) sets the player dead but still offers the "Fishing Hole" link instead of the graveyard.
- Charm can go negative; fishing turns can go negative after the boot/corpse results (displayed as 0).
- The helper functions are named `check1()`/`check2()` without a module prefix, so they could clash with another module's functions.
