# The Balrog

`classic-lotgd/balrog.php` · **Category:** Forest Specials · **Version:** 1.5 · **Author:** John M (based on Mad Monk by Ges)
**Requires:** None
**Source:** balrog.zip from dragonprime-reborn.ca

## Summary
A rare, hard forest boss for veteran players: a Balrog attacks near the village. Standing and winning gives a large experience reward, gold and charm; fleeing costs charm; losing kills the player.

## What it does
Forest event (weight 15). Players with `mindk` dragon kills or fewer (default 10) only feel a chill and nothing happens.
- **Stand**: fight the Balrog (level +1, attack/defense ×`atk`/`def` (1.3) of the player's, HP ×`hp` (1.2) of max HP). A 15-round "Flaming Aura" buff burns the player each round for 0 to a quarter of their max HP. No fleeing.
  - **Win**: experience +15% (×0.8 above level 9, ×1.2 below level 6, +20 at level 1), full heal, gold = 3 × max HP + 123, +5 charm, news line. If charm is then 10 or less it is raised to 10 (a Dryad thanks you); if charm is 100 or more the town also gives 4–6 gems.
  - **Lose**: die, lose 5% experience and all gold, news line.
- **Flee**: -5 charm and two news lines (you fled; the town was destroyed).

## Settings
| Setting | Description | Default |
|---|---|---|
| mindk | Dragon kills needed before a player meets the Balrog (must exceed this) | 10 |
| atk | Multiplier of player's attack for creature attack (0–2) | 1.3 |
| def | Multiplier of player's defense for creature defense (0–2) | 1.3 |
| hp | Multiplier of player's max HP for creature hitpoints (0–2) | 1.2 |

## Player preferences
None.

## Hooks
- Event hook `forest` (15).

## Database & files
None.

## Notes
- The check is `dragonkills <= mindk`, so a player needs `mindk + 1` DKs, not `mindk`.
- The "city was attacked" news line has a `%s` with no argument.
- Reads settings `aug`, `mxs`, `rdm` that do not exist (unused). Charm can go negative after fleeing.
