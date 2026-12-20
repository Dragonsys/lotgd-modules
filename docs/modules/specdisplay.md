# Specialty Display

`classic-lotgd/specdisplay.php` · **Category:** Stat Display · **Version:** 0.2 · **Author:** Chris Vorndran
**Requires:** None
**Source:** lotgd-archivist/1.x_modules (misc_wayback)

## Summary
Shows the player's specialty name in the character stats panel.

## Resurrection compatibility
**Not planned for conversion.** The game's character panel already shows level, race and specialty.

## What it does
- Adds a "Specialty" line under "Vital Info" (both names configurable) showing the name of the player's current specialty, as reported by the specialty modules.
- Players can turn it off with the `user_showspec` preference.

## Settings
| Setting | Description | Default |
|---|---|---|
| title | Title of category it goes under | Vital Info |
| name | Name of the stat display | Specialty |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| user_showspec | Do you wish for Specialty to be displayed | 1 |

## Hooks
- `charstats` – adds the stat line.

## Database & files
None.

## Notes
- Calls the `specialtynames` hook on every hook call, even when the display is off.
- A player with no specialty (e.g. right after a dragon kill) triggers an undefined-index notice and shows an empty value.
- The `user_prefs` array in getmoduleinfo is not a key core understands; the setting works through the normal `prefs` entry.
