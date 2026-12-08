# achievements System

`improbable-island/modules/achievements.php` · **Category:** Improbable · **Version:** 2009-12-15 · **Author:** Dan Hall
**Requires:** None
**Source:** lotgd-archivist/Improbable-Island

## Summary
An unfinished stub for a per-player achievements list. It stores nothing useful and shows nothing to players; there is no reason to enable it. Improbable Island's working equivalent is the `medals` module.

## What it does
- On a player's bio page (`bioinfo` hook) it loads the achievements array and only passes each entry to `debug()`, so only superusers with debug output see anything.
- `achievements_award_medal()` is a helper other code could call to store an achievement, but nothing in this module or the repo's other II modules calls it.
- No village nav, no run page (`achievements_run()` is empty).

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| achievements | Player's achievements array (view only) | array() |

## Hooks
- `bioinfo` – dumps the achievements array to debug output.

## Database & files
No tables or files.

## Notes
- Runs on stock core as-is, but does nothing visible.
- `achievements_show_achievements($acctid)` ignores `$acctid` and always reads the viewing player's own pref, not the bio owner's.
- `achievements_award_medal()` uses an undefined `$name` (the parameter is `$vname`), so the stored name would always be empty.
