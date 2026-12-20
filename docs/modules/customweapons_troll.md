# Race - Custom Troll Weapons

`classic-lotgd/customweapons_troll.php` · **Category:** Races · **Version:** 1.1 · **Author:** Christian Rutsch
**Requires:** racetroll 1.0 (core module), racedwarf 1.1 (core module)
**Source:** customweapons_troll.zip from dragonprime-reborn.ca

## Summary
Gives Troll characters their own list of weapon names (sticks, clubs, flails, morningstars) and keeps them out of the normal weapon shop except in the Dwarf city.

## Resurrection compatibility
**Not planned for conversion.** Its Troll weapon names were written for one other server.

## What it does
- Whenever a weapon is named through the core `modify-weapon` hook (weapon shop listings, etc.), a Troll's weapon of damage N gets the Nth name from the `weapons` list. If the list is too short, the last name is used.
- In the village, Trolls lose the weapon shop link (`weapons.php`) unless they are in the racedwarf module's city (`villagename` setting of `racedwarf`).

## Settings
| Setting | Description | Default |
|---|---|---|
| weapons | Comma-separated list of weapon names, one per damage level (no blanks or special characters) | `2Stick, `2Stone, `2Branch, `2Club, `2Stone Club, `2Crude Club, `2Spiked Club, `2Brass Flail, `2Iron Flail, `2Steel Flail, `2Silver Flail, `2Iron Morningstar, `2Steel Morningstar, `2Silver Morningstar, `2Morningstar of Slaughtering |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| hitpoints | Save the user's hitpoints (unused) | 0 |

## Hooks
- `modify-weapon` – renames the weapon for Trolls by damage level.
- `village` – hides the weapon shop for Trolls outside the Dwarf city.

## Database & files
None.

## Notes
- The race check compares against the literal string "Troll"; it will not work if the Troll race is renamed or translated.
- The `hitpoints` pref is never used.
