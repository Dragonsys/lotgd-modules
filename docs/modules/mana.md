# Mana Core

`classic-lotgd/mana.php` · **Category:** Specialties · **Version:** 1.1 · **Author:** Thanatos
**Requires:** None
**Source:** mana.zip from dragonprime-reborn.ca

## Summary
A base "mana" resource for other skill/spell modules to use. On its own it only shows a mana stat, refills it daily and slowly raises the maximum; nothing in this module spends mana.

## Resurrection compatibility
**Not planned for conversion.** A shell module whose add-ons are not converted, so it does nothing alone.

## What it does
- **Character stats:** adds a line under "Vital Info" named after the `mananame` setting, showing current/maximum mana.
- **New day:** current mana is refilled to maximum.
- **Specialty increments:** each time the `incrementspecialty` hook fires (a player gains a specialty point, normally on level-up), a counter goes up. After `reqlevels` increments (default 10) the player gains +1 maximum mana, is refilled, and the counter resets. Until then it prints how many more are needed.
- **Install:** creates an empty `skills` table (spell definitions: name, level requirement, mana cost, rounds, damage ranges, attack/defence modifiers, lifetap, regen, etc.) for companion modules to fill. This module never reads it.

## Settings
| Setting | Description | Default |
|---|---|---|
| reqlevels | Levels (specialty increments) needed for an extra mana point | 10 |
| mananame | Name shown for mana | Mana |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| curmana | Current mana | 0 |
| maxmana | Maximum mana | 10 |
| lvlgain | Increments gained toward the next mana point | 0 |

## Hooks
- `newday`: refill mana.
- `charstats`: mana display.
- `incrementspecialty`: count toward and grant extra max mana.

## Database & files
Creates table `skills` on install (if it does not exist); drops it on uninstall.

## Notes
- The CREATE TABLE uses `TYPE=MyISAM`, which MySQL 5.5+ rejects, so on modern servers the table is not created (silently).
- Uninstall drops `skills` even if another module created it.
- The "levels to go" message counts down from `reqlevels` minus the counter before it was incremented, so it is off by one.
