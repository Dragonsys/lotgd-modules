# Turn Tavern

`classic-lotgd/turntavern.php` · **Category:** RPGSL · **Version:** 2.01 · **Author:** RPGSL
**Requires:** None
**Source:** turntavern.zip from dragonprime-reborn.ca

## Summary
A village tavern that sells extra forest turns for gold, with a daily limit. It can optionally move between villages, and can sometimes give bonus turns at the cost of hit points.

## Resurrection compatibility
**Not planned for conversion.** I'm not planning to convert this tavern.

## What it does
- Adds a nav (named by `name`, default "Turn Tavern") under the village's tavern heading. Where it appears:
  - `move` off: only in the village set in `mloc`.
  - `move` on and `move_runonce` on: in one village picked at random each server day (stored in `place`).
  - `move` on and `move_runonce` off: each player gets their own random village every new day (pref `userplace`).
- Menu prices scale with level: small tankard `smallperlevel` x level gold for `smallturns` turns (30/level, 1 turn), medium 80/level for 3 turns, large 130/level for 5 turns. A size is only offered if the player has the gold and it fits under the daily limit.
- The daily limit is `drinksallowed` turns (default 15). The counter resets on each player's new day, or only on the server's new day if `runonce` is on (so resurrections do not reset it).
- Optional bonus (`extra`): chance = `extrachance` % x turns in the tankard. On success the turns are multiplied by `turnsgained` (default 2). If `canlose` is on, the player then loses `hploss` % of max HP per turn gained, capped at `maxloss` %.
- If the player reaches the limit, entering shows "You've had enough today".

## Settings
| Setting | Description | Default |
|---|---|---|
| name | Name of Turn Tavern | Turn Tavern |
| drinksallowed | Number of turns allowed on new day | 15 |
| runonce | Drink count only resets on a new game day | 0 |
| smallperlevel | Cost of small tankard per level | 30 |
| smallturns | Turns from a small tankard | 1 |
| mediumperlevel | Cost of medium tankard per level | 80 |
| mediumturns | Turns from a medium tankard | 3 |
| largeperlevel | Cost of large tankard per level | 130 |
| largeturns | Turns from a large tankard | 5 |
| extra | Chance for extra turns | 0 |
| extrachance | Percent per turn bought that extra turns are awarded | 1 |
| turnsgained | Multiplier for extra turns | 2 |
| canlose | Lose hit points when extra turns are awarded | 1 |
| hploss | Percent of max HP lost per turn bought | 10 |
| maxloss | Maximum percent of HP lost | 75 |
| candie | Characters can die from the HP loss | 1 |
| move | Tavern moves randomly | 0 |
| move_runonce | Only move on each server new day | 1 |
| place | Today's location when moving once a day | capital |
| mloc | Location when not moving | capital |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| drinks | Turns bought today | 0 |
| userplace | This player's tavern location today | capital |

## Hooks
- `newday-runonce`: picks the shared location; resets every player's `drinks` if `runonce` is on.
- `newday`: picks a per-player location; resets `drinks` if `runonce` is off.
- `village`: adds the tavern nav in the right village.
- `changesetting`: follows a rename of the capital for `mloc`.

## Database & files
No tables. `modules/turntavern/readme.txt` has the standard install steps only.

## Notes
- The `candie` = No branch is broken: `$hploss = $session['user']['hitpoints'] -= 1` followed by subtracting `$hploss` leaves the player at 0 HP, the opposite of the intended "set to 1". With `candie` on, HP can go to 0 or below, but the player is not marked dead.
- Bonus turns count toward `drinks`, so a lucky drink can push the player past `drinksallowed`.
- The purchase step never checks gold or the limit again; it counts on the tavern only showing affordable options.
