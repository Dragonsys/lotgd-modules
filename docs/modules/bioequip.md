# Bio: Show Weapon/Armor

`classic-lotgd/bioequip.php` · **Category:** General · **Version:** 0.1 · **Author:** Chris Vorndran
**Requires:** None
**Source:** bioequip.zip from dragonprime-reborn.ca

## Summary
Shows the weapon and armor names of the player whose bio is being viewed. Players can hide this with a preference unless the admin overrides it.

## Resurrection compatibility
**Not planned for conversion.** It only shows the weapon and armor names in bios.

## What it does
- In a bio's stat list, if the viewed player has `user_showequip` on (or `override` is on), prints "Weapon: …" and "Armor: …".

## Settings
| Setting | Description | Default |
|---|---|---|
| override | Admin overrides the player's choice (always show) | 0 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| user_showequip | Allow others to see your weapon/armor in your bio | 1 |

## Hooks
- `biostat`: prints weapon and armor.

## Database & files
Reads `weapon` and `armor` from `accounts`.

## Notes
- The Bio Viewing module hides its own weapon/armor lines when this module is active.
