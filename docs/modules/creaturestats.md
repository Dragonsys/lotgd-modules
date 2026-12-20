# Modify Creature Stats

`classic-lotgd/creaturestats.php` · **Category:** Administrative · **Version:** 1.1 · **Author:** JT Traub
**Requires:** None
**Source:** lotgd-archivist/lotgd_1.x (1.0.6+classic+jt+ext/modules)

## Summary
Adds per-creature fields to the creature editor so an admin can add or subtract hit points, attack, defence, gold and gem chance for individual forest creatures without editing the base creature formula.

## What it does
- In the creature editor each creature gets the "Modify Creature Stats" fields (flat adds, negative values subtract), with a warning about game balance.
- When a creature is encountered, its gold, HP, attack and defence get the configured amounts added. Gold cannot go below 0; HP, attack and defence cannot go below 1.
- Gem chance: the creature's `addgem` value is meant to be added to the forest gem chance (250 would mean 2 gems plus a 50% chance of a third, according to the editor note).

## Settings
None.

## Player preferences
None.

Creature preferences (`prefs-creatures`):

| Preference | Description | Default |
|---|---|---|
| addhit | Add how many hit points | 0 |
| addatk | Add how much attack | 0 |
| adddef | Add how much defence | 0 |
| addgold | Add how much gold | 0 |
| addgem | Add how much chance of finding a gem | 0 |

## Hooks
- `creatureencounter`: applies HP, attack, defence and gold changes.
- `alter-gemchance`: adds the gem chance for forest creatures.

## Database & files
Stores values as object prefs on creatures (`module_objprefs`).

## Notes
- The gem part only works if the core passes `type` = `forest` and `creatureid` to `alter-gemchance`. Stock 1.1.x passes only `chance`, so `addgem` has no effect there (the jt+ext core it came from presumably passed them).
