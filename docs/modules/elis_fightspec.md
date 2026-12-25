# Kampfspezialisierung - Basismodul (Fighting Specialization - Base Module)

`classic-lotgd/elis_fightspec.php` · **Category:** Eliwoods Module · **Version:** 0.4 · **Author:** Eliwood
**Requires:** None
**Source:** fightspec.zip from dragonprime-reborn.ca

## Summary
Framework (German) that makes each player pick a "fighting specialization" (e.g. sword or axe fighting) at their first new day after each dragon kill. It does nothing on its own; the actual choices come from add-on modules such as `fightspec_base`.

## Resurrection compatibility
**Not planned for conversion.** A German-only framework that does nothing by itself, and its only add-on supplies two styles, sword and axe fighting. I'm leaving the pair out.

## What it does
- On new day, once the player has spent dragon points and has a race and specialty, if their `fightspec` is "Unbekannt" (unknown) or empty, a "Wie kämpfst du?" ("How do you fight?") page is shown. Add-on modules add the choices via the `chosefightspec` hook; choosing one stores it and calls `setfightspec`.
- If no add-on offers any choice, the player is told so and set to "Schwertkampf" (sword fighting).
- The specialization is shown in the player's bio ("Kampfspezialisierung").
- On dragon kill the specialization is reset to "Unbekannt".

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| fightspec | Fighting specialization (enter "Unbekannt" or blank to reset) | Unbekannt |

## Hooks
- `newday-intercept` – shows the choice page.
- `biostat` – shows the specialization in bios.
- `dragonkill` – resets it.

Provides hooks `chosefightspec` (add choice navs with `&setfightspec=<name>`) and `setfightspec`.

## Database & files
None.

## Notes
- The hook re-implements the core new-day dragon point spending (`pdk=1` with POSTed `hp`/`ff`/`at`/`de`). Values are not cast to integers: fractional numbers that add up to the right total (e.g. 0.5 + 0.5) make the `while($pdkhp)` loops never reach zero, so that request loops until it runs out of memory, and max HP can become fractional.
- The race check `(race != RACE_UNKNOWN) || (race != false)` is always true.
- `$resline` is used without being declared global, so it is always empty in the "Weiter" links.
