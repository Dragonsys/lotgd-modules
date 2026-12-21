# Find Weenie Tots

`classic-lotgd/findweenietots.php` · **Category:** Forest Specials · **Version:** 1.1 · **Author:** Boofo, based on Eric Stevens' Find Gold
**Requires:** None
**Source:** findweenietots.zip from dragonprime-reborn.ca

## Summary
A joke reskin of Find Gold: the player stumbles on "Al's" hidden stash of Weenie Tots and Al pays them to go away.

## Resurrection compatibility
**Not planned for conversion.** A joke reskin of Find Gold, which the game already has.

## What it does
- Random forest event (weight 100).
- The player gets gold between level x `mingold` and level x `maxgold` (default 10–50 per level). Logged in the debug log.

## Settings
| Setting | Description | Default |
|---|---|---|
| mingold | Minimum gold to find (multiplied by level), 0–50 | 10 |
| maxgold | Maximum gold to find (multiplied by level), 20–150 | 50 |

## Player preferences
None.

## Hooks
- Event hook `forest` (chance 100).

## Database & files
None.

## Notes
- The author field contains a link to an external website, shown in the module manager.
