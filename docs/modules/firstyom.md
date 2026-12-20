# First YOM

`classic-lotgd/firstyom.php` · **Category:** Administrative · **Version:** 20070112 · **Author:** Sixf00t4
**Requires:** None
**Source:** firstyom0.zip from dragonprime-reborn.ca

## Summary
Sends a welcome in-game mail (Ye Olde Mail) to every newly created character.

## Resurrection compatibility
**Not planned for conversion.** The converted `welcomemail` already does the same.

## What it does
- When a character is created, it sends a mail with the configured subject and body, from the configured account id (0 = system message).

## Settings
| Setting | Description | Default |
|---|---|---|
| subject | Subject of the mail | Thanks for signing up! |
| from | Sender account id (0 for system message) | 0 |
| msg | Body of the mail | Thanks for signing up! If you have any questions, feel free to use the "petition for help" link. Also be sure to read and understand the FAQ section. |

## Player preferences
None.

## Hooks
- `process-create`: sends the welcome mail to the new account.

## Database & files
None (uses core `systemmail`).

## Notes
- The hook handler does not check the hook name; it only registers one hook, so this is harmless.
