# Confections Shop

`classic-lotgd/robertconf.php` · **Category:** Village · **Version:** 1.0 · **Author:** Chris Vorndran, idea: Robert
**Requires:** None
**Source:** robertconf.zip from dragonprime-reborn.ca

## Summary
A village candy shop: each confection costs a little gold and heals a few hitpoints, but eating too many gives a tummy ache that bans the player for a few days and costs hitpoints each morning.

## What it does
- "Robert's Confections" appears in the market section of the `shoploc` village.
- Each confection costs `cost` gold (default 10) and heals 1–`tophp` hitpoints (default 4; current HP only, can exceed max).
- The confection type (cookie, tart, pastry, sugarbomb) rotates each system new day.
- Buying more than `max` (default 10) in a day causes a tummy ache: news line, banned for `oust` game days (default 2). On each of those new days the player loses the total HP they gained from candy (min 1 HP).
- The daily count resets each new day.

## Settings
| Setting | Description | Default |
|---|---|---|
| max | Confections per day before a tummy ache | 10 |
| cost | Cost per confection | 10 |
| tophp | Maximum HP gained per confection | 4 |
| who | Owner's name | Robert |
| oust | Game days banned after a tummy ache | 2 |
| shoploc | Shop location | capital |
| cycle | Current confection type | 0 (cookies) |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| amnt | Confections bought today | 0 |
| totalhp | Total HP gained | 0 |
| tummy | Has a tummy ache | 0 |
| daysleft | Days left of the ban | 0 |

## Hooks
- `village`: shop link.
- `newday-runonce`: rotates the confection.
- `newday`: tummy-ache countdown and daily reset.
- `changesetting`: follows village renames.

## Database & files
None.

## Notes
- The "you are now allowed to visit the candy shop once more" message is printed on every new day for every player whose `daysleft` is 0, i.e. almost everyone, every day.
