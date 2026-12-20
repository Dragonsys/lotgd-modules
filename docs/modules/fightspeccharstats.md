# Kampfspezialisierung Stat-display

`classic-lotgd/fightspeccharstats.php` · **Category:** Stat Display · **Version:** 1.0 · **Author:** Haku
**Requires:** None (reads the pref of elis_fightspec)
**Source:** fightspeccharstats.zip from dragonprime-reborn.ca

## Summary
Meant to show the player's fighting specialisation (from elis_fightspec) as "Kampfspezialität" in the "Vital Info" section of the character stats. As written it does not work (see notes).

## Resurrection compatibility
**Not planned for conversion.** It does not work as written.

## What it does
- Intended: adds a "Kampfspezialität" line under "Vital Info" in the stats bar with the value of elis_fightspec's `fightspec` pref (e.g. Schwertkampf).

## Settings
None.

## Player preferences
None.

## Hooks
- `charstat` (registered) — but the handler checks for `charstats`.

## Database & files
None.

## Notes
- **Bug:** install registers the hook `charstat`, while the core hook and the `switch` case are `charstats`. The hook never fires, so nothing is displayed. Changing the `module_addhook` call to `charstats` and reinstalling would fix it.
- No `requires` entry for elis_fightspec.
