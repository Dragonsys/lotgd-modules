# vonrohr

`classic-lotgd/vonrohr.php` · **Category:** Lenny's Modules · **Version:** 1.0 · **Author:** Landfloh
**Requires:** None (uses alignment if active)
**Source:** vonrohr.zip from dragonprime-reborn.ca

## Summary
A German joke forest event: the player meets two Swiss TV personalities (Roman Kilchsperger and Chris von Rohr) who insist on performing their show. Sitting through it has one of ten random, mostly bad, outcomes, including death.

## Resurrection compatibility
**Not planned for conversion.** A German joke about two TV personalities.

## What it does
Forest event, chance 100, single screen with no choices. Outcomes by a 1-100 roll:
- 1-10: all gold on hand lost (dropped while fleeing).
- 11-20: charm reduced to 75%.
- 21-30: the player dies of boredom (alive off, 0 HP, news line); no gold or experience is lost.
- 31-40: all remaining forest turns lost.
- 41-50: HP set to 1 (poisoned by berries).
- 51-60: an ogre kills the performers; +2 forest turns.
- 61-70: experience reduced to 80%.
- 71-80: Ramius appears and all favour is lost.
- 81-90: the player beats them up; alignment -5 (if alignment is active).
- 91-95: lose 2 forest turns.
- 96-100: lose half of current HP.

## Settings
None.

## Player preferences
None.

## Hooks
- Event hook `forest` (chance 100).

## Database & files
None.

## Notes
- All text is German and stored in Latin-1, so umlauts may display wrongly on UTF-8 servers. It depicts real, named people.
- The file runs code at include time (sets global `$from` and `$op`, and includes `modules/alignment.php` if alignment is active).
- The alignment outcome calls `align()`, which is defined in `modules/alignment/func.php`, not in `modules/alignment.php`; unless another hook has already loaded that file on the page, this is a fatal "undefined function" error.
- The 91-95 outcome can take turns below 0. The 10% death chance and 10% loss of all turns are harsh for an unavoidable event.
