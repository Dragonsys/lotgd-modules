# Building Hitpoints

`improbable-island/modules/buildinghitpoints.php` · **Category:** Improbable · **Version:** 2010-03-09 · **Author:** Dan Hall
**Requires:** None declared (uses cityprefs)
**Source:** lotgd-archivist/Improbable-Island

## Summary
An unfinished framework for giving Outpost buildings hitpoints that players could repair or reinforce. Only helper functions exist; nothing is visible in game.

## What it does
- The `village` hook is registered but empty.
- `buildinghitpoints_run()` is empty; comments say it was meant to show a repair page using Stamina actions from the Dwellings system, and allow reinforcement above maximum.
- Helper functions (not called by anything in this module):
  - `buildinghitpoints_register_building()` – meant to add a building with a nav to block when damaged.
  - `buildinghitpoints_get_data()` / `_set_data()` – read/write the per-city array.
  - `buildinghitpoints_determine_navs()` – would block a damaged building's nav and add "Repair X" or "Reinforce X" links.

## Settings
None.

## Player preferences
No player prefs. City prefs (`prefs-city`, stored through cityprefs):

| Preference | Description | Default |
|---|---|---|
| buildinghitpoints | Outpost's Building Hitpoints array | array() |

## Hooks
- `village` – registered, does nothing.

## Database & files
- Uses `modules/cityprefs/lib.php` (`get_cityprefs_cityid`) and city objprefs, so the `cityprefs` module must be installed.

## Notes
- The helpers do not work as written: `register_building()` never saves its data; `get_data()` builds `$ret` but returns the raw serialized string `$data`; `determine_navs()` links to `op=repair` which the empty run function does not handle.
- No value in enabling it.
