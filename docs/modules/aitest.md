# Creature A.I. Script Tester

`classic-lotgd/aitest.php` · **Category:** Administrative · **Version:** 1.0 · **Author:** Iori
**Requires:** None (needs a core with creature A.I. scripts and multi-enemy battles, i.e. 1.1.1 DragonPrime Edition or later)
**Source:** aitest.zip from dragonprime-reborn.ca

## Summary
A grotto tool for staff to fight any creature (or up to 20 copies of it) to test creature A.I. scripts, with optional stat scaling and no rewards by default.

## Resurrection compatibility
**Not planned for conversion.** A developer test page, and the core refuses custom creature AI.

**Works on Resurrection v1.1.0, with one part lost.** Creature tester works, but only the two bundled creature behaviours exist to test. Details: `src/Game/CreatureAi.php:11-14` `supported()` accepts only `bundled:gypsy-bandit` and one legacy script; any other AI script throws (`lib/extended-battle.php:518-524`). Fighting creatures with scaled stats still works. (Core file paths are in the Resurrection v1.1.0 source.)

## What it does
- "Creature Testing" appears in the grotto for megausers and players with the `access` pref (they also need grotto access).
- **Select:** a drop-down of all creatures grouped by level, or only those with an A.I. script if `scriptonly` is on, plus the number of enemies (1–20). "Complete Heal" restores full HP for free.
- **Battle:** each enemy is passed through `buffbadguy`, then health/attack/defense are scaled by `buffhp`/`buffattack`/`buffdefense` %. Gold and experience are zeroed unless `allowgold`/`allowexp` are on. Other modules can adjust enemies through the `aitest` hook.
- Victory pays any allowed gold/experience the way the core forest does. Defeat leaves the tester at 1 HP instead of dying. Running returns to the selection page.

## Settings
| Setting | Description | Default |
|---|---|---|
| buffhp | Enemy HP % (100 = unchanged) | 100 |
| buffattack | Enemy attack % | 100 |
| buffdefense | Enemy defense % | 100 |
| allowgold | Allow gold | No |
| allowexp | Allow experience | No |
| scriptonly | Only list creatures with A.I. scripts | No |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| access | Player has access to the tester | 0 |

## Hooks
- `superuser`: grotto link.

## Database & files
Reads `creatures`. Helpers: `modules/aitest/run.php` (page) and `modules/aitest/func.php` (`aitest_loadenemy`). `modules/aitest/aitest/` duplicates them.

## Notes
- Provides the `aitest` hook for other modules.
- The posted creature `id` is put into SQL unquoted (staff-only).
- The grotto link is added without a nav heading, so it lands under whatever heading came before it.
