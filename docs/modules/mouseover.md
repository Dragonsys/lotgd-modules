# Mouse Over Script

`classic-lotgd/mouseover.php` · **Category:** General · **Version:** 1.1 · **Author:** TeMpTeD, with modifications by CortalUX
**Requires:** None
**Source:** mouseover.zip from dragonprime-reborn.ca

## Summary
Adds tooltip pop-ups to the weapon and armor lines in the character stats showing their attack/defense and value, using the bundled domTT JavaScript library.

## What it does
- On every page, adds tooltip CSS and loads `modules/mouseover/domLib.js` and `domTT.js` into the page head.
- In the stats bar, the Weapon and Armor lines become links; hovering shows "Weapon Details: Attack: X | Value: Y" or "Armor Details: Defense: X | Value: Y". Each can be turned off per player.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| user_weapon | Show weapon with mouseover | 1 |
| user_armor | Show armor with mouseover | 1 |

## Hooks
- `everyfooter` – injects CSS and scripts via `headscript`.
- `charstats` – replaces the Weapon and Armor stat lines.

## Database & files
JavaScript library (domTT 0.70 by Dan Allen) in `modules/mouseover/domLib.js` and `domTT.js`; readme in `modules/mouseover/readme.txt` (install = copy the folder and activate).

## Notes
- Weapon and armor names are run through `appoencode(..., true)`, which does not escape HTML. If any other module lets players set custom weapon or armor names, those names could inject HTML or script into the stats bar.
- The tooltip uses `makeTrue()`, which must be provided by the domTT library; it is.
- Loads two script files on every page view.
