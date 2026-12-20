# The cloudisland

`classic-lotgd/cloud.php` · **Category:** Castle · **Version:** 1.0 · **Author:** Apollon und BansheeElhayn
**Requires:** castle 1.2
**Source:** castleV1.2.zip from dragonprime-reborn.ca

## Summary
A role-play chat location in the Castle module's garden: a short walk to an island in a fog-covered pond with its own commentary area. Mostly flavour, with small random rewards.

## What it does
- **Castle yard**: adds "To the Castle's Garden" and a line about the garden path to the castle description.
- **Garden page**: a random scene (1 in 10 each): two of them give +1 charm, one multiplies current hit points by 1.01. "Forward" leads to the island.
- **Cloud island**: description, a reminder that it is for peaceful role-play, and a 20-line commentary area (`cloud`, talk verb "whispers"). "Back to the Castle Yard" returns to the castle.

## Settings
None.

## Player preferences
None.

## Hooks
- `castle`: garden nav.
- `castle_desc`: garden description text.
- `moderate`: registers the `cloud` commentary section for moderators.

## Database & files
No tables; commentary section `cloud`.

## Notes
- The charm and HP bonuses have no daily limit, so a player can walk Castle -> Garden repeatedly to farm charm (about 20% per visit). The HP multiplier can push HP above maximum.
- `require_once "common.php"` inside `run` is redundant.
