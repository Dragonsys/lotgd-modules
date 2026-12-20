# Admin PvP Immunity

`classic-lotgd/adminpvp.php` · **Category:** PVP · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** None
**Source:** Module Packs__modules_all.zip from dragonprime-reborn.ca

## Summary
Makes listed admin accounts immune to PvP: they cannot be attacked and are shown sleeping among roses.

## What it does
- When the PvP target list is built, any target whose account ID is in `who` is marked invalid. If they are in the player's current town, a line says they are asleep and cannot be attacked.

## Settings
| Setting | Description | Default |
|---|---|---|
| who | Comma-separated account IDs of the admins | 1,7 |

## Player preferences
None.

## Hooks
- `pvpmodifytargets` (priority 100): marks admins invalid.

## Database & files
None.

## Notes
- Uses `each()`, removed in PHP 8.
- The default list includes ID 7, which is specific to the author's server.
