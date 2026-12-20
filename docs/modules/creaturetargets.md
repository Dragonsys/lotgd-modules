# Creature Targets

`classic-lotgd/creaturetargets.php` · **Category:** General · **Version:** 2008-09-24 · **Author:** Dan Hall
**Requires:** None
**Source:** creature_targets_20080924.zip from dragonprime-reborn.ca

## Summary
Lets admins give a creature up to six "hit areas" (e.g. a head, a lens, a battery) that the player can aim for in combat. Each area has its own hit-point pool; aiming changes the creature's stats for that round, and destroying an area can permanently weaken (or strengthen) the creature or deal bonus damage. From Improbable Island.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. It adds fields to the enemy (`target1`..`target6`, `creaturestartinghealth`, `phase`, `oldhitpoints`, `revert`) and relies on the PHP AI script `ai/creaturetargetai.php`. Resurrection's `src/Game/ForestCombatState.php` throws "Unexpected combat field" for any enemy key outside its fixed list, and `execute_ai_script()` runs only the bundled behaviours (`CreatureAi::supported()`). The "Aim for" links would not show, and the fight would stop with an error.

## What it does
- For creatures with `usetargets` on, the fight nav gets "Aim for the <target>" links for every area that still has hit points.
- Aiming at an area: for that round the creature's attack and defence are multiplied by the area's `hitatk`/`hitdef`, and the area's `hitmsg` is shown. Damage dealt that round is taken from both the creature and the area's pool.
- An area's pool is `hitpoints`% of the creature's starting health. When it reaches 0: `killmsg` is shown, the creature's attack/defence are multiplied by `killatk`/`killdef` for the rest of the fight, and `killhp`% of its starting health is removed as a bonus.
- Normal "Fight" and auto-fight attack the body as usual.
- After each round the remaining hit points of each area are listed.
- **Install step:** copy `modules/creaturetargets/creature_targets_20080924/ai/creaturetargetai.php` to an `ai/` folder in the game root (create it if needed). The module tells the creature to run `ai/creaturetargetai.php` as its AI script; without the file combat breaks for those creatures.

## Settings
None.

## Player preferences
None. Creature preferences (`prefs-creatures`), repeated for targets 1–6:

| Preference | Description | Default |
|---|---|---|
| usetargets | Use multiple targets on this enemy at all | 0 |
| targetN | Name of target | (empty) |
| hitpointsN | Target hit points as a % of the creature's total hit points | 0 |
| killatkN | Creature attack multiplier once the target is destroyed | 1 |
| killdefN | Creature defence multiplier once the target is destroyed | 1 |
| killhpN | % of starting hit points removed when the target is destroyed | 0 |
| killmsgN | Message when the target is destroyed | (empty) |
| hitatkN | Creature attack multiplier while this target is attacked | 1 |
| hitdefN | Creature defence multiplier while this target is attacked | 1 |
| hitmsgN | Message shown when attacking the target | (empty) |

## Hooks
- `creatureencounter` – copies the target data onto the creature, sets the AI script and starting health.
- `fightnav-specialties` – adds the "Aim for the ..." fight links.
- `apply-specialties` – applies the per-round stat change and hit message when a target is chosen.
- `battle` – records each enemy's hit points before the round.

## Database & files
No tables. Helper AI script `modules/creaturetargets/creature_targets_20080924/ai/creaturetargetai.php` must be copied to `<game root>/ai/`.

## Notes
- If the creature already has its own AI script, the module does not install its script and the target pools are never reduced.
- The modifiers are multipliers but declared as `int` settings, so fractional weakenings (e.g. 0.5) may not be storable through the editor depending on how the editor handles `int`.
- The source comments mention modifications to `battle.php` to run the script at the start of the round; no such patch is included.
- Several `debug()` calls are left in (dump the full enemy arrays for users who see debug output).
- The module's header comments contain crude joke text about its test creatures.
