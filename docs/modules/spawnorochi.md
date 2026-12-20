# Spawn Orochimaru

`classic-lotgd/spawnorochi.php` · **Category:** Dragon · **Version:** 1.0 · **Author:** Oliver Brendel, some code+idea from XChrisX
**Requires:** None
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
Makes the final boss (the "dragon", Orochimaru on Shinobi Legends) harder for veteran players: from 25 dragon kills he can split off clones during the fight, and very experienced players also face extra enemies.

## Resurrection compatibility
**Not planned for conversion.** It gives the dragon a creature AI script that spawns clones in the fight, and Resurrection does not run creature AI scripts or spawn creatures mid-fight. Its texts and reinforcements are also Shinobi Legends ones.

## What it does
- Only for players with 25 or more dragon kills.
- Gives the boss an AI script: each round, 1 in 4 chance (while his HP is above `minhp`, default 100) that he reduces his HP to `multiplierhp` × current (default 0.6) and spawns a clone with that HP. Clones are not the essential leader and are not auto-targeted.
- Marks the boss as the essential leader (killing him ends the fight).
- Players with more than `killdk` dragon kills (default 100) and at least 100 dragon kills get round(ln(DKs)) + 3 reinforcements, picked at random from a fixed list of 16 creature IDs and buffed like normal forest creatures.

## Settings
| Setting | Description | Default |
|---|---|---|
| minhp | Min HP he or a clone needs to reproduce (100–1000) | 100 |
| multiplierhp | HP multiplier applied before he produces a clone (0.1–1.5) | 0.6 |
| killdk | Minimum DKs for reinforcements (50–500) | 100 |

## Player preferences
None.

## Hooks
- `buffdragon` (priority INT_MAX, so it runs last) – adds the AI script, the leader flag and reinforcements.

## Database & files
- `modules/spawnorochi/oro_reinforcements.php` – spawns the reinforcements; uses `lib/extended-battle.php` and `lib/forestoutcomes.php` (`buffbadguy`).
- Creature IDs 15, 16, 23, 26, 36, 69, 73, 84, 96, 106, 112, 114, 243, 250, 251, 347 are hard-coded and must exist in your `creatures` table.

## Notes
- The reinforcement file has its own hard-coded `dragonkills >= 100` check, so a `killdk` below 100 has no effect.
- It passes creature IDs (not creature arrays) to `battle_spawn()`, and uses the `creatureaiscript`, `essentialleader` and `istarget` fields; this relies on the Shinobi Legends / 1.1.x extended battle code.
- The 25-DK threshold is hard-coded.
