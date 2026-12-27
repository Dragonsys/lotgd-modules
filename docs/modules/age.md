# Age

`classic-lotgd/age.php` · **Category:** Stat Display · **Version:** 1.0b · **Author:** Lurch
**Requires:** None
**Source:** age.zip from dragonprime-reborn.ca

## Summary
Shows the character's age in the stat bar.

## Resurrection compatibility
**Not planned for conversion.** A clean-room rewrite, [Stat Panel](statpanel.md) (`statpanel`), replaces it, together with the nine other stat display modules: a new module for Resurrection Enhanced, in [enhanced/statpanel/](../../enhanced/statpanel/README.md).

## What it does
- Adds "Age" under "Vital Info" in the character stats. Age is the core `age` field (days played since the last DK) plus 10.
- Players can hide it with `user_showspec`.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| user_showspec | Display age | Yes |

## Hooks
- `charstats`: adds the stat.

## Database & files
None.

## Notes
None.
