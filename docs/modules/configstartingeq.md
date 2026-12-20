# Configure Starting Equipment

`classic-lotgd/configstartingeq.php` · **Category:** General · **Version:** 1.0 · **Author:** Torne
**Requires:** None
**Source:** configstartingeq.zip from dragonprime-reborn.ca

## Summary
Lets the admin change the names of the starting weapon and armor from the usual "Fists" and "T-Shirt".

## What it does
- **New character** (`process-create`): sets the account's weapon and armor names to the configured values.
- **Dragon kill**: sets the weapon and armor names again after the reset.
- Only the names change; attack, defense and values stay as core sets them.

## Settings
| Setting | Description | Default |
|---|---|---|
| startingweapon | Weapon to start a new character with | Fists |
| startingarmor | Armor to start a new character with | T-Shirt |

## Player preferences
None.

## Hooks
- `process-create`: renames new characters' gear.
- `dragonkill`: renames gear after a dragon kill.

## Database & files
Updates `accounts.weapon` and `accounts.armor` on creation.

## Notes
- Released under CC BY-NC-SA 2.5.
