# phpbb Integration

`classic-lotgd/phpbb.php` · **Category:** Forums · **Version:** 1.1.0 · **Author:** Simon Welsh
**Requires:** None
**Source:** phpbb0.zip from dragonprime-reborn.ca

## Summary
When a new game account is created, also creates a matching user in a phpBB (2.x-style) forum database. Uses the removed `mysql_*` API and unescaped input, so it does not run on PHP 7+ and is unsafe as written.

## Resurrection compatibility
**Not planned for conversion.** It links the game to an outside forum (phpBB) that the game does not support.

## What it does
- On account creation, connects to the forum database with the configured server/user/password, and inserts a row into `<prefix>users` with the login name, an MD5 of the password (the core's pre-hashed `!md5!` value is used as-is), registration time and email.
- Stores the new forum user id in the player's `id` pref.
- Dead code for SMF (`members` table) is present but disabled (`switch (0)`).

## Settings
| Setting | Description | Default |
|---|---|---|
| server | Forum database server | localhost |
| user | Database user | (empty) |
| password | Database password | (empty) |
| database | Database name | (empty) |
| prefix | Table prefix | phpbb_ |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| id | Forum user id | (empty) |

## Hooks
- `process-create`: creates the forum user.

## Database & files
Writes to an external forum database (`<prefix>users`). The forum DB password is stored as a plain module setting.

## Notes
- Uses `mysql_connect`/`mysql_query`/`mysql_insert_id`, removed in PHP 7: account creation will fatal-error while the module is active.
- **Security:** the login name and email from the account-creation form are inserted into the forum SQL without escaping (core's name validation limits the name, but the email is only loosely checked), so a crafted email can inject SQL into the forum database. On any connection or query error the hook calls `die()`, aborting account creation.
- Plain unsalted MD5 matches only old phpBB 2 password storage; phpBB 3 users created this way cannot log in.
