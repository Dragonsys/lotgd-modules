# Bait Shop

`classic-lotgd/bait.php` · **Category:** Poseidon Pool · **Version:** 1.8 · **Author:** Arune - Kevin Hatfield
**Requires:** None declared; needs the [Poseidon Pool](poseidonpool.md) hub (installs as `pool`, archived at `classic-lotgd/poseidonpool/pool.php`) and its fishing modules
**Source:** poseidon98.zip from dragonprime-reborn.ca

## Summary
Kerra's Baitshop at the Poseidon Pool: players buy worms and minnows for fishing, and it grants daily fishing turns to players with dragon kills.

## What it does
- **Pool**: "Bait Shop" nav for players with at least 1 dragon kill. Kerra only sells to players with **2 or more** dragon kills; others are told they are not experienced enough.
- Shows the pack contents (worms and minnows); the pack holds 50 items total.
- Buy worms (`wormcost`, default 112 gold each) or minnows (`minnowcost`, default 138) by typing a quantity. The amount is capped by free pack space; negative numbers become 0; the purchase is refused if the player cannot afford it.
- **New day**: players with a dragon kill get `fishone` fishing turns.
- **Dragon kill**: all bait is removed.

## Settings
| Setting | Description | Default |
|---|---|---|
| fishone | DK 1+ how many fish turns (0–5) | (none, so 0) |
| wormcost | Worm cost | 112 |
| minnowcost | Minnow cost | 138 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| worms | Worms carried | 0 |
| minnows | Minnows carried | 0 |
| fishturn | Fishing turns left today | 0 |

## Hooks
- `newday`: sets fishing turns.
- `pool`: Bait Shop nav.
- `dragonkill`: clears bait.

## Database & files
None.

## Notes
- `fishone` has no default, so players get 0 fishing turns until an admin sets it.
- The price shown on the "would you like to buy?" page uses undefined variables (`$wormgold`, `$minnowgold`), so it is blank.
- The confirmation message is saved with `set_module_pref('message', text, $buy)`, which passes the quantity as the module name, so the "hands you N worms" message never shows.
- The quantity comes from `$_POST['buy']` without integer casting; fractional values are accepted.
- `require_once("common.php")` inside the run function is unnecessary.
