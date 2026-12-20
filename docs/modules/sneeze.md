# Sneeze

`classic-lotgd/sneeze.php` · **Category:** Inn Specials · **Version:** 1.1 · **Author:** Shannon Brown
**Requires:** None
**Source:** sneeze.zip from dragonprime-reborn.ca

## Summary
An inn event where a sick patron sneezes on the player, who wakes up next day with a cold (a defense penalty). Has protection settings so it does not hit new or busy players too often.

## What it does
- Inn event, chance 100 only if the player has at least `dkprot` DKs, at most `ffprot` forest turns left, and was last sneezed on more than `dayprot` days ago; otherwise 0.
- The event is a single message; the player is marked as sneezed on.
- At the next new day the player gets "Common Cold": defense x0.85 for 200 rounds.

## Settings
| Setting | Description | Default |
|---|---|---|
| dkprot | Protect users under this many DKs | 0 |
| ffprot | Protect users with more than this many forest fights left | 10 |
| dayprot | Days of protection after being sneezed on (0-10) | 5 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| lastsneeze | Days since the player was last sneezed on | 0 |

## Hooks
- `newday`: counts days and applies the cold the day after a sneeze.
- Event hook `inn`: `sneeze_chktest()`.

## Database & files
None.

## Notes
- New characters start with `lastsneeze` 0, so with the default `dayprot` of 5 they are protected for their first six days.
- Purely a penalty event; there is no way to avoid it once it fires.
