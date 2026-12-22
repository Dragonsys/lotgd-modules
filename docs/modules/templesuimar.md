# Temple of Suimar

`classic-lotgd/templesuimar.php` · **Category:** Village · **Version:** 1.0 · **Author:** John M, based on Goblin Hotel by Shannon Brown
**Requires:** drinks 1.1 (core)
**Source:** templesuimar.zip from dragonprime-reborn.ca

## Summary
A village temple where a priestess sells a small blessing buff or, for a much higher price, removes curse buffs left by other modules and fully heals the player.

## Resurrection compatibility
**Not planned for conversion.** I'm leaving this village temple unconverted.

## What it does
- "Temple of Suimar" in the tavern section of the village set in `templesuimarloc`. Players more drunk than the drinks module's `maxdrunk` are turned away.
- **Blessing** (`price` x level gold): buff "Suimar's Blessing", defense x1.02 for 10 rounds.
- **Curse Removal** (`cprice` x level gold, plus 3 forest fights): strips the five buffs named in `curse1`–`curse5`, heals to full, and resets the player's title to the standard dragon-kill title.

## Settings
| Setting | Description | Default |
|---|---|---|
| price | Cost for blessing (x level) | 100 |
| cprice | Cost for curse removal (x level) | 2000 |
| curse1 | Buff name that can be removed | dwcurse |
| curse2 | Buff name that can be removed | wraithcurse |
| curse3 | Buff name that can be removed | kiss |
| curse4 | Buff name that can be removed | mistcurse |
| curse5 | Buff name that can be removed | cursednec |
| templesuimarloc | Where the temple appears | game's village name |

## Player preferences
None.

## Hooks
- `village` – temple nav.
- `changesetting` – follows a village rename.

## Database & files
None.

## Notes
- Curse removal replaces the player's title with `get_dk_title()`, wiping any custom or purchased title (for example from a title shop or a curse module).
- The blessing uses the buff name `buzz`, so it replaces the drinks module's ale buff.
- Curse removal subtracts 3 turns without checking, so turns can go negative.
- Unused code: `$suits` (undefined), `$city` from a ghosttown setting.
