# Fertigkeiten-Anzeige (Skill Display)

`classic-lotgd/statsfert.php` · **Category:** Stat Display · **Version:** 1.0 · **Author:** Nico Lachmann
**Requires:** fertigkeiten 1.0
**Source:** fertigkeiten.zip from dragonprime-reborn.ca

## Summary
Shows the seven "Fertigkeiten" skill values (archery, climbing, cooking, music, riding, sneaking, swimming) in the character stats sidebar, as numbers, coloured bars, or both. Part of the German Fertigkeiten package.

## Resurrection compatibility
**Not planned for conversion.** It only displays skills from the German Fertigkeiten package, which is not planned either.

## What it does
- Adds a "Fertigkeiten" section to the stats with Bogen (archery), Klettern (climbing), Kochen (cooking), Musizieren (music), Reiten (riding), Schleichen (sneaking) and Schwimmen (swimming).
- Each player chooses the display in preferences: not shown, numeric, graphical (default), or both.
  - **Numeric:** base value plus any modifier, e.g. `45+5` or `45-5`.
  - **Graphical:** a bar `barsize` pixels wide, coloured from red (low) through yellow to green (high), with the bonus part in `boncolor` and the malus part in `malcolor`.
- Install fails (returns false) unless `fertigkeiten` is active.

## Settings
| Setting | Description | Default |
|---|---|---|
| barsize | Width of the skill bar in pixels | 100 |
| malcolor | HTML colour for the malus part of the bar | #ff8888 |
| boncolor | HTML colour for the bonus part of the bar | #aaffaa |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| user_fertigkeiten | Show skills: nicht (no), numerisch, grafisch, numerischgrafisch | grafisch |

## Hooks
- `charstats` – the skill section.

## Database & files
No tables. Requires `lib/fert.php` from the fertigkeiten package (in this repo at `modules/fertigkeiten/lib/fert.php`, must be copied to the game's `lib/`); it is loaded at the top of the file, so the module fails to load at all if that file is missing.

## Notes
- Declares global helper functions `modsign()`, `pctcolor()` and `bar()` without a module prefix; any other code defining a function with the same name (e.g. `bar`) causes a fatal "cannot redeclare" error.
- A `choose-specialty` case exists in the hook handler but the hook is never registered (dead code).
- Admin-entered colour settings are inserted into the HTML unescaped (admin-only input).
