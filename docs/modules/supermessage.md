# Superuser Messaging

`classic-lotgd/supermessage.php` · **Category:** Administrative · **Version:** 1.11 · **Author:** Chris Vorndran
**Requires:** None
**Source:** supermessage0.zip from dragonprime-reborn.ca

## Summary
A Grotto tool to send a system mail bulletin to staff members, grouped by a staff "position" pref the admin sets per user.

## Resurrection compatibility
**Not planned for conversion.** A staff bulletin by system mail is something the game's own mail handles, so this one stays unconverted.

## What it does
- Grotto: "Message Superusers" under Module Configurations, for megausers (or, if `admins` is on, for anyone with `SU_EDIT_USERS`).
- Three targets, each showing the recipient list and a message box:
  - **All Staff** – position 1 or higher.
  - **Moderators** – position 2 or lower.
  - **Admins** – position 3 or higher.
- The message is sent as a system mail with the subject from `subject`.
- Staff positions are set in each user's module prefs (User Editor): 0 Not On, 1 Moderator, 2 Senior Moderator, 3 Junior Admin, 4 Admin, 5 Senior Admin, 6 Owner.

## Settings
| Setting | Description | Default |
|---|---|---|
| subject | Subject line for message | A Message from Staff, For Staff |
| admins | Do admins (SU_EDIT_USERS) have access? | 0 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| isuser | Is this user on the mailing list | 0 |
| position | Staff position (0 Not On … 6 Owner) | 0 |

## Hooks
- `superuser` – Grotto nav.

## Database & files
Reads `module_userprefs` and `accounts`; sends mail through `lib/systemmail.php`.

## Notes
- The Moderators query uses `value <= '2'`, which also matches users whose position was explicitly set back to 0 ("Not On").
- The Admins list query contains a stray backslash before a line break, which ends up in the SQL and makes the recipient list query fail (sending still works).
- `isuser` is never used.
- The module page never checks the superuser flags itself; it trusts that only the Grotto link leads there.
