# Blocker

`classic-lotgd/blocker.php` · **Category:** Administrative · **Version:** 1.1 · **Author:** Oliver Brendel
**Requires:** None
**Source:** blocker.zip from dragonprime-reborn.ca

## Summary
Blocks new account registrations whose email address matches a block list, optionally only warning the admin. The list is partly downloaded from the author's website on every registration.

## What it does
- On character creation it fetches `http://documents.todestanz.de/email.txt`. If the first line contains "Verified", the remaining lines are used as blocked addresses; otherwise the remote list is ignored.
- It adds the comma-separated addresses from `blockedmails`.
- If the new account's email *contains* any listed string, registration is refused with a message (unless `blockwarn` is on), and if `notify` is on the admin gets a plain email with the IP, name, email and time.

## Settings
| Setting | Description | Default |
|---|---|---|
| notify | Email the game admin when a blocked address tries to register | 1 |
| blockedmails | Extra email addresses to block (comma-separated) | |
| blockwarn | Only alert the admin, do not block | 0 |

## Player preferences
None.

## Hooks
- `check-create`: email check during registration.

## Database & files
No tables. External URL: `http://documents.todestanz.de/email.txt` (fetched with `pullurl` on every registration). Sends mail with PHP `mail()`.

## Notes
- The remote list is controlled by a third party; whoever controls that domain can block any address (a line like `@` would block everyone). If the site is down, each registration waits for the fetch to time out.
- Matching is a substring test, so a short entry can block unrelated addresses.
- `override_forced_nav` is set but the module has no page, so it has no effect.
