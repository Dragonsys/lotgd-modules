# Charm Display

`classic-lotgd/charmdisplay.php` · **Category:** Stat Display · **Version:** 0.2 · **Author:** Chris Vorndran
**Requires:** None
**Source:** lotgd-archivist/1.x_modules (misc_wayback)

## Summary
Lets players show their charm value, and an optional compliment based on it, in the character stats panel.

## Resurrection compatibility
**Not planned for conversion.** A clean-room rewrite, [Stat Panel](statpanel.md) (`statpanel`), replaces it, together with the nine other stat display modules: a new module for Resurrection Enhanced, in [enhanced/statpanel/](../../enhanced/statpanel/README.md).

## What it does
- Two player preferences (both off by default). When on, the "Personal Info" stats block shows:
  - **Charm:** the current charm value.
  - **Compliment:** a title from five levels split by thresholds `one`/`two`/`three`/`four` (10/30/50/70). Female titles: Plain, Cute, Pretty, Gorgeous, Beautiful. Male titles: Plain, Muscular, Handsome, Ravishing, Debonair.

## Settings
| Setting | Description | Default |
|---|---|---|
| one | Minimum charm of level two (below this is level one) | 10 |
| two | Threshold of the next level | 30 |
| three | Threshold of the next level | 50 |
| four | Threshold of level five | 70 |
| onef … fivef | Female titles, levels 1–5 | Plain, Cute, Pretty, Gorgeous, Beautiful |
| onem … fivem | Male titles, levels 1–5 | Plain, Muscular, Handsome, Ravishing, Debonair |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| user_showcharm | Show charm in stats | 0 |
| user_esteem | Show the compliment | 0 |

## Hooks
- `charstats` – adds the stat lines.

## Database & files
None.

## Notes
- The getmoduleinfo has an extra `user_prefs` array duplicating `prefs`; core ignores it.
- The settings labels name "Level One…Four" thresholds, but each value is the minimum of the next level up (see the module's own note).
