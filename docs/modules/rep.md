# Reputacja

`classic-lotgd/rep.php` · **Category:** Ciuf · **Version:** 0.1.0 · **Author:** Ciuf
**Requires:** None
**Source:** lotgd-archivist/smok (modules)

## Summary
An unfinished Polish "reputation" module. It only displays a player's reputation and the total reputation of their home city in the character stats; nothing in the module awards reputation.

## Resurrection compatibility
**Not planned for conversion.** It is an unfinished Polish reputation module that only shows a value nothing ever awards.

## What it does
- Adds a "Reputacja" (reputation) block to the character stats with:
  - "Twoja" (yours): the player's `rep` pref.
  - "Miasta rodzinnego" (home city): the sum of `rep` for all players whose `cities` home city equals the player's.
- Reputation must be set by an admin in the player's prefs or by another module.

## Settings
| Setting | Description | Default |
|---|---|---|
| rep_for_boss_kill | Reputation for killing a boss | 5 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| rep | The player's reputation | 0 |

## Hooks
- `charstats` – shows player and home-city reputation.

## Database & files
No tables. Queries `module_userprefs` directly.

## Notes
- `rep_for_boss_kill` is never used.
- The SQL uses the bare table name `module_userprefs` instead of `db_prefix()`, so it fails on installs with a table prefix. The home-city name is put into SQL unescaped; a city name with an apostrophe breaks the query.
- Runs an unindexed self-join of `module_userprefs` on every character stats render.
- Calls `require_once("common.php")` at the top of the module file (harmless, already loaded).
