# Save Days

`classic-lotgd/savedays.php` · **Category:** General · **Version:** 1.00 · **Author:** ShinobiIceSlayer
**Requires:** None
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
Gives players extra forest turns for game days they missed, so occasional players can catch up. Players can opt out.

## What it does
- Once per game day (on the first new day run), every account's `daysmissed` counter goes up by 1; accounts without the pref get it created at 1.
- When a player takes their new day, missed days = `daysmissed` − 1. They gain missed days × `turns` (default 10) extra turns, capped at `maxturns` (default 50), and the counter resets to 0.
- If the player has set `user_reject`, they get nothing (a message says so) and the counter is not reset.

## Settings
| Setting | Description | Default |
|---|---|---|
| turns | Turns gained for each missed day (1–25) | 10 |
| maxturns | Maximum turns a user can gain | 50 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| daysmissed | How many days the user has missed | 0 |
| user_reject | Opt to not receive extra turns for missed days | 0 |

## Hooks
- `newday-runonce` – increments every player's counter and inserts missing rows.
- `newday` – grants the turns and resets the counter.

## Database & files
Writes `module_userprefs` directly with a bulk `UPDATE` and a multi-row `INSERT`.

## Notes
- The subquery that finds accounts without the pref uses the unprefixed table name `module_userprefs`, so it breaks on servers with a database table prefix.
- The insert builds one row per account in a single statement; on large servers this can exceed `max_allowed_packet`.
- Players who opted out keep accumulating `daysmissed`; if they later turn the option off they get the capped bonus at once.
