# Minzer's Skill Shop

`classic-lotgd/skillshop.php` · **Category:** Village · **Version:** 2.3 · **Author:** Reznarth, updated by Chris Vorndran
**Requires:** None
**Source:** skillshop.zip from dragonprime-reborn.ca

## Summary
A village shop where the player pays gold to refresh the uses of their current specialty, normally once per day.

## Resurrection compatibility
**Not planned for conversion.** It is one of three versions of the same shop that sells extra specialty uses, and I'm keeping none of them. I removed the converted copy.

## What it does
- **Minzer's Skill Shop** appears in the market section of `shoploc` for players with at least `mindk` dragon kills.
- Entering shows Minzer (race and description from settings) and the price: `cost` x level gold (default 1000 x level).
- **Refresh Skills** sets the player's current specialty `uses` to (skill level / 3) + 1, the normal new-day amount. The option is hidden if the player cannot afford it or already has at least skill/3 uses left.
- After `max` refreshes in a day the shop refuses until the next new day.

## Settings
| Setting | Description | Default |
|---|---|---|
| cost | Gold per level to refresh skills | 1000 |
| max | Max refreshes per day | 1 |
| race | Minzer's race | Elf |
| descrip | Minzer's description | Minzer is a tall male, about six feet... |
| mindk | Minimum DK before the shop appears | 0 |
| shoploc | Where Minzer appears | game's village name |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| refresh | Refreshes used today | 0 |

## Hooks
- `newday`: resets `refresh`.
- `changesetting`: follows a village rename.
- `village`: shop link.

## Database & files
None.

## Notes
- **Bug:** a refresh sets `refresh` to 1 instead of adding 1, so with `max` above 1 the daily limit is never reached and players can refresh without limit (as long as they pay).
- Works with specialty modules that store `uses` and `skill` prefs (the core-style specialties).
