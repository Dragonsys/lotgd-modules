# River of Souls

`classic-lotgd/styx.php` · **Category:** Graveyard Specials · **Version:** 25082004ger · **Author:** A. Rauch (anpera)
**Requires:** None
**Source:** styx-098pre4.zip from dragonprime-reborn.ca

## Summary
A graveyard (shades) special in which dead players may try to escape death, trade with an old soul, or "haunt" a random chat area of the living world. Text is in German; install adds English translations to the translations table.

## What it does
- Graveyard event, chance 100 (the graveyard only runs events if the game's graveyard special chance is above 0). Living players are redirected to the village.
- **Try to escape**: 1 in 4 chance (none if the player has no grave fights left) to come back to life with 1 HP, spirits -6 and 2 fewer turns (if more than 2), with a news line. Failure just returns to the graveyard; nothing is spent.
- **Examine this place** (with grave fights left; otherwise nothing is found): 
  - 1 in 3: meet Hatetepe, who trades: 1 grave fight for 1 gem; 3 grave fights for 5 gems; 1 gem for 5 favor; 10 favor for 2 gems; or haunting. Provides hook `styx` for extra offers.
  - 2 in 3: a chance to "haunt" – pay 1 favor per page view to read and post in a randomly chosen commentary section of the living (not shades or superuser sections).
  - otherwise nothing.

## Settings
None.

## Player preferences
None.

## Hooks
- Event hook `graveyard` – chance 100.

Hook provided: `styx` (extra navs in Hatetepe's shop).

## Database & files
- Install inserts ~40 English rows into `translations` (uri `module-styx`); uninstall deletes them.
- Picks a random section with `SELECT section FROM commentary ORDER BY rand() LIMIT 1` (full table scan on large commentary tables).

## Notes
- Escape attempts cost nothing, so dead players can retry each time the event fires.
- Install uses `each()`, removed in PHP 8; the translation inserts assume the old column order of `translations`.
- The file starts with `if ($_GET['op']=="download")` outside any function: requesting `modules/styx.php?op=download` directly prints the module's source; and if any page that includes the module has `op=download`, the module's functions are never defined.
- Uses `tlschema("module-styx")` without resetting it.
