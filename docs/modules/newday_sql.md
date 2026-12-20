# Newday Sql

`classic-lotgd/newday_sql.php` · **Category:** Administrative · **Version:** 1.1.0 · **Author:** kickme
**Requires:** None
**Source:** newday_sql.tar.gz from dragonprime-reborn.ca

## Summary
Lets admins enter raw SQL and raw PHP in the module settings to be run at each game day (once) and/or at every player's new day.

## Resurrection compatibility
**Not planned for conversion.** It runs raw SQL and PHP from its settings.

## What it does
- `sql1` / `php1` run on `newday-runonce` (once per game day); `sql2` / `php2` run in the `newday` hook for each player's new day (with `$args` and the player's session in scope).
- PHP output is captured and printed to the page.
- Each block runs only when its "Run" flag (`disablesql1` etc., despite the name) is 1, which is the default, but empty fields do nothing.

## Settings
| Setting | Description | Default |
|---|---|---|
| sql1 | SQL run once per game day | (empty) |
| disablesql1 | Run sql? | 1 |
| sql2 | SQL run on every new day | (empty) |
| disablesql2 | Run sql? | 1 |
| php1 | PHP run once per game day | (empty) |
| disablephp1 | Run php? | 1 |
| php2 | PHP run on every new day | (empty) |
| disablephp2 | Run php? | 1 |

## Player preferences
None.

## Hooks
- `newday-runonce`: runs `sql1` and `php1`.
- `newday`: runs `sql2` and `php2`.

## Database & files
Runs whatever SQL is configured. `modules/newday_sql/newday_sql.tar_x/._newday_sql.php` is a macOS resource-fork file from the archive, not code.

## Notes
- **Security:** anyone who can edit module settings can execute arbitrary SQL and PHP (`eval`) on the server through this module. Only enable it if module-settings access is limited to fully trusted admins.
- The per-player PHP branch (`php2`) calls `ob_get_contents()`/`ob_end_clean()` without `ob_start()`, so its output is lost and it may end an outer output buffer.
- Errors in the stored code break every new day.
