# Goody Shop

`classic-lotgd/goodyshop.php` · **Category:** Village · **Version:** 1.3 · **Author:** Qwyxzl
**Requires:** None
**Source:** goodyshop.zip from dragonprime-reborn.ca

## Summary
A village bakery ("Gizmo's Goodies") with a shop cat. Players can pet the cat for a tiny defence buff and buy up to three baked goods a day, each giving a random good or bad effect (hitpoints, gold, gems, turns, buffs).

## Resurrection compatibility
**Not planned for conversion.** I have no plans to convert the bakery.

## What it does
- Adds **Gizmo's Goodies** to the market nav in the village `shoploc` (subject to the DK limits below).
- **Pet Gizmo** (`petsallowed` per day, default 1; 0 = unlimited): 5-round buff, defence x1.05.
- **Goodies**: three random baked goods are picked each new day (from 11 names), priced `price` x level, 2x and 3x (default 5, 10, 15 gold per level). Each can be eaten once a day, up to `eatsallowed` per day (default 1).
- On buying: `gizmoattacks`% chance (default 10) the cat steals it and the owner gives a chocolate heart instead (+1 charm). Otherwise a roll decides the result; larger goodies shift the roll toward better outcomes:
  - About 40% "OH NO!" results: cavity (lose 30–50% of current HP), gold nugget but broken tooth (lose roughly half HP, gain up to level x `gold` gold), gem but broken tooth (+1 gem, lose HP), or upset tummy (-1 turn, or a Tummyache attack x0.95 buff that survives new day if the player has 1 turn or less).
  - About 60% good results: gold nugget, full heal (or +5–15% HP above max if already full), Hyperactivity buff (attack x1.05 for 5–15 rounds), +10–25% HP, +1 gem, +1 turn, or +2 turns.
- Each result is written to the debug log.

## Settings
| Setting | Description | Default |
|---|---|---|
| dkmin | DK at which the shop appears | 0 |
| levelmin | Level at which the shop appears (1–15) | 1 |
| dkmax | DK at which the shop disappears (0 = never) | 0 |
| shoploc | Where the shop appears | game's default village name |
| owner | Shop keeper's name | `7Pye`3wack`1et |
| eatsallowed | Times a player may eat per day (1–3) | 1 |
| petsallowed | Times players may pet Gizmo per day (0 = infinite) | 1 |
| gizmoattacks | Percent chance for Gizmo to steal the goody (1–15) | 10 |
| price | Cost of the low priced goody per level (middle 2x, high 3x) | 5 |
| gold | Highest gold nugget value, multiplied by level | 20 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| eatstoday | Times eaten today | 0 |
| goodyone / goodytwo / goodythree | Names of today's three goodies | (empty) |
| eatenone / eatentwo / eatenthree | Has eaten the low / middle / high priced goody | No |
| petstoday | Times petted Gizmo today | 0 |

## Hooks
- `village`: shop link.
- `changesetting`: follows a village rename.
- `newday`: resets daily counters and picks new goody names.

## Database & files
None.

## Notes
- Helper functions are declared globally without a module prefix (`can_be_seen`, `goody_names`, `buy_goodies`, `make_reward`). No other module in this repo uses those names, but any future module that does will cause a "cannot redeclare" fatal error.
- The DK/level visibility check only runs when `dkmax` is non-zero, so `dkmin` and `levelmin` are ignored with the default `dkmax` = 0. `levelmin` is also compared against the player's DK count, not their level.
- With `petsallowed` = 0 the cat buff can be refreshed without limit (it is small).
- Several results can push hitpoints above maximum.
