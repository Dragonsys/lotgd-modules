# DragonKill Display

`classic-lotgd/dragonkills.php` · **Category:** Stat Display · **Version:** 0.3 · **Author:** Michael Tartre, modified by MarcTheSlayer
**Requires:** None
**Source:** dragonkills0.zip from dragonprime-reborn.ca

## Summary
Lets players show their dragon-kill count in the character stats panel.

## Resurrection compatibility
**Not planned for conversion.** A clean-room rewrite, [Stat Panel](statpanel.md) (`statpanel`), replaces it, together with the nine other stat display modules: a new module for Resurrection Enhanced, in [enhanced/statpanel/](../../enhanced/statpanel/README.md).

## What it does
- Players who turn on the preference see "DragonKills" under Personal Info.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| user_showdks | Do you wish for DKs to be shown | 0 |

## Hooks
- `charstats` – adds the stat line.

## Database & files
None.

## Notes
- Overlaps with `displaycp`, which offers the same line.
