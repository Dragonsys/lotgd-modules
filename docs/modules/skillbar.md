# Skill Bar

`classic-lotgd/skillbar.php` · **Category:** Stat Display · **Version:** 1.1 · **Author:** Christian Rutsch, bug fixed by MarcTheSlayer
**Requires:** None
**Source:** skillbar.zip from dragonprime-reborn.ca

## Summary
Shows each specialty the player has uses left in as a "current / max" line with a small coloured bar in the character stats. Display only.

## What it does
- Under a "Skills" heading in the stats sidebar, one line per specialty with remaining uses > 0: `uses / max` plus a bar that is green above 60%, yellow above 25%, red below.
- At each new day (hooked last) it records every specialty's `uses` as the day's maximum. When `incrementspecialty` raises uses during the day (e.g. on a skill level-up), the maximum is raised by the same amount, so the bar stays correct.
- If no maximum has been stored yet (new characters), it is built from current uses on first display.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| max | Serialized array of maximum uses per specialty (view only) | empty |

An undeclared pref `skills` stores the specialty skill levels at new day (not used for display).

## Hooks
- `charstats`: draws the bars.
- `incrementspecialty` (priority 1, `skillbar_dohook`): remembers uses before the change.
- `incrementspecialty` (priority INT_MAX, `skillbar_dohook2`): adds any increase to `max`.
- `newday` (priority INT_MAX): stores the day's maximums.

## Database & files
None.

## Notes
- Works with any specialty module that keeps its remaining uses in a pref named `uses`.
- If a specialty's stored max is 0 while uses are above 0 (e.g. uses granted by another module without `incrementspecialty`), the bar divides by zero (a warning on PHP 7, a fatal DivisionByZeroError on PHP 8).
