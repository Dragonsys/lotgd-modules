# SMF Integration

`classic-lotgd/smfbridge.php` · **Category:** Forums · **Version:** 1.0 · **Author:** Simon Welsh (smf code from phpbb.php), ShadowRaven (Melissa Sturman) SMF bridge
**Requires:** None (an SMF 1.x forum database)
**Source:** smfbridge.zip from dragonprime-reborn.ca

## Summary
When a new game account is created, also creates a matching member in a Simple Machines Forum (SMF 1.x) database with a random temporary password, and mails the forum login to the player at their first new day. Uses the removed `mysql_*` API and puts registration form input into SQL unescaped.

## Resurrection compatibility
**Not planned for conversion.** It links the game to an outside forum (SMF) that the game does not support.

## What it does
- **On account creation:** generates a 6-character password, stores it in the player's `pass` pref, connects to the SMF database with the configured credentials, and inserts a row into `<prefix>members` (name, email, SHA1(login+password), IP, activated, post group 4). The new SMF member id is stored in pref `id`.
- **At new day:** if the forum login has not been sent yet, mails the player the forum URL, username and temporary password (from `from`, 0 = system), then sets `sent`.

## Settings
| Setting | Description | Default |
|---|---|---|
| server | SMF database server | localhost |
| user | Database user | empty |
| password | Database password | empty |
| database | Database name | empty |
| prefix | SMF table prefix | smf_ |
| forum | Forum URL | http:// |
| from | Account id the mail comes from (0 = system) | 0 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| id | SMF member id | none |
| pass | Temporary forum password (stored in plain text) | empty |
| sent | Password mail sent | 0 |

## Hooks
- `process-create`: creates the SMF member.
- `newday`: sends the login mail.

## Database & files
Connects to a second (SMF) MySQL database and inserts into `<prefix>members`. Stores the forum database password in plain text in module settings.

## Notes
- **Security:** the login name and email come from the anonymous account-creation POST data and are inserted into the SMF SQL inside single quotes without escaping, so anyone registering can run SQL injection against the forum database.
- Uses `mysql_connect`/`mysql_query`/`mysql_insert_id` (removed in PHP 7) and `$string{...}` string offsets (removed in PHP 8). On any database error it calls `die()`, aborting game account creation midway.
- The temporary forum password is stored in plain text in prefs and sent by in-game mail; the SMF password hash is unsalted SHA1 (a random `passwordSalt` is stored but not used in the hash).
- Built for the SMF 1.x members schema; it will not work with SMF 2.x.
