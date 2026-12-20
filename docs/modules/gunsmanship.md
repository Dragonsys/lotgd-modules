# Gunsmanship

`classic-lotgd/gunsmanship.php` · **Category:** Specialties · **Version:** 1.01 · **Author:** Jeffrey D. Riddle
**Requires:** None
**Source:** gunsmanship.zip from dragonprime-reborn.ca

## Summary
A gun-themed player specialty (code `GS`) with four combat skills. It was built from a specialty template and still contains template placeholder text in what players see.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. Adds a new specialty (GS); any player who picks it can no longer get a new day. Details: Specialty code `GS` (gunsmanship.php:54-58 offers newday.php?setspecialty=GS). lib/newday_daily.php:96-97 `resurrection_newday_validate()` throws "Invalid bundled identity" unless specialty is DA/MP/TS. Also forest.php:27-29 refuses `skill`/`l` and lib/fightnav.php:51-56 never fires `fightnav-specialties` in the forest. (File paths are in the Resurrection v1.1.0 source.)

## What it does
- Offered on the new-day specialty choice when the player has none. Choosing it prints "You were raised around guns."
- Skill points: each specialty increment (e.g. from forest wins) adds 1 skill; every 3rd point gives an extra use. Daily uses = floor(skill / 3), plus the game's `specialtybonus` if this is the player's specialty.
- Combat skills (cost in uses):
  - **Fast Reload** (1): 5 rounds, enemy defense x0.5.
  - **Fright Shot** (2): 5 rounds, one minion doing 5–8 damage per round.
  - **Double-Barreled Shotgun** (3): 5 rounds, regenerate 10 HP per round.
  - **Deadly Aim** (5): buff "Deadly Shot", 1 round, attack x4.
- Skill and uses reset to 0 on dragon kill.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| skill | Skill points | 0 |
| uses | Uses allowed today | 0 |

## Hooks
- `choose-specialty`, `set-specialty`: specialty selection.
- `specialtycolor`, `specialtynames`, `specialtymodules`: register the specialty.
- `incrementspecialty`: add skill points and uses.
- `newday`: set daily uses.
- `fightnav-specialties`: combat skill links.
- `apply-specialties`: apply the chosen buff and spend uses.
- `dragonkill`: reset skill and uses.

## Database & files
Uninstall sets `specialty=''` for all accounts with `GS`.

## Notes
- Template leftovers are visible to players: the colour code is the literal string "Color Code (`!)", so menus read "Color Code (Gunsmanship"; the choice text is "Little Anecdote, to go alongside the Specialty Name"; pref titles say "Skill Set Name".
- The skill nav labels contain a broken non-UTF-8 bullet character.
- `specialtymodules` returns `specialtygunsmanship` instead of the real module name `gunsmanship`, so other modules that use that hook to adjust a player's specialty prefs (e.g. foilwench, holyguild, restorespecialty) write to the wrong module.
- The file starts with the short tag `<?`; it will not run if `short_open_tag` is off.
