# Save turns

`classic-lotgd/sturns.php` · **Category:** General · **Version:** 1.0 · **Author:** Simon Welsh
**Requires:** None
**Source:** sturns.tar.gz from dragonprime-reborn.ca

## Summary
Lets players "bank" game days they missed: if the server has had more new days than the player has taken, a "Newday" link lets them take the missed ones later. Optionally capped.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. It lets players bank missed game days and take them later through a "Newday" link. Resurrection allows one normal new day per game day: `resurrection_newday_eligible()` in `lib/newday_daily.php` checks the `lastnewday` marker, so the link only shows "Your normal New Day is already complete". Taking a banked day would mean rewinding that marker, which works around one of the core's daily safeguards.

## What it does
- A global counter (`count`) goes up once per game day (`newday-runonce`). Each player's `turns` pref goes up on each of their new days (not on resurrection).
- While the player's count is behind the server count, a "Newday" nav (hotkey `/`) linking to `newday.php` is shown in the village and on the news page. Clicking it runs a full new day.
- If `limit` is above 0, the backlog is trimmed on new day so a player can be at most `limit` days behind.

## Settings
| Setting | Description | Default |
|---|---|---|
| limit | Max days to bank, 0 = no limit | 0 |
| count | Number of days (view only) | 0 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| turns | Number of days taken | 0 |

## Hooks
- `newday-runonce` – increments the server day count.
- `newday` – increments the player's count, applies the limit.
- `footer-village`, `footer-news` – show the Newday link.

## Database & files
None. The archive's `modules/sturns/sturns.tar_x/._sturns.php` is a macOS resource-fork file, not code.

## Notes
- Players who existed before the module was installed start at 0 while `count` also starts at 0, so this is fair only from install onward. New characters created later start at 0 and immediately have the full server backlog (unless `limit` is set).
- Default `limit` 0 means unlimited banking; consider setting a limit.
