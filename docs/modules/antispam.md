# Antispam

`classic-lotgd/antispam.php` · **Category:** Administrative · **Version:** 1.2 · **Author:** Qwyxzl
**Requires:** None
**Source:** antispam.zip from dragonprime-reborn.ca

## Summary
Lets staff "mail mute" players: a muted player can still use the mail window, but everything they send is silently redirected to a dummy account and deleted. Includes tools to delete a spammer's unread mail and an option to auto-mute new characters.

## Resurrection compatibility
**Not planned for conversion.** A setting-name typo makes every new-character mute permanent, and its notification mails carry a number instead of the message text, so I'm leaving it out.

## What it does
- **Install** creates a dummy account (login `devnull`, or `devnull0`, `devnull1`… if taken; title "Farmboy") and stores its id and login. Uninstall deletes it.
- **Muting**: while `muted` is set, any mail the player sends has its recipient replaced with the dummy account, and mail to the dummy account is deleted on the next popup page.
- **Superuser grotto** (needs `SU_EDIT_USERS`): Mail Mute / UnMail Mute / Delete Spam / Notify pages, each taking a character login.
  - Mute asks for a length in days (0 or less = permanent).
  - Delete Spam deletes all unread mail sent by the player and reports how many read mails they have sent.
  - Notify sends the `title` / `message` system mail once.
- **Bios** (needs `SU_EDIT_COMMENTS` and `allowmod`): Mute / Unmute / Notify navs on a player's bio. Moderator mutes last `modlength` days (default 3).
- **New characters**: if `newbiemute` is on, every new character is muted on creation, optionally with a notification mail.
- **New day**: counts mute days and lifts the mute when `length` is reached.

## Settings
| Setting | Description | Default |
|---|---|---|
| allowmod | Allow moderators to mail mute a player from bio? | Yes |
| modlength | How long moderator mutes last (0 or less = infinite) | 3 |
| title | Subject line of the mute notification | Your Mail Privileges |
| message | Message sent when notifying a player of their mute | Your mail sending privileges have been suspended. If you have any questions please petition. |
| newbiemute | Automatically flag new characters for mail mute? | No |
| newbienotify | Automatically notify new players that they have been muted? | No |
| newbie length | How many days to keep new players muted (0 or less = infinite) | 3 |
| login | Login of the devnull character (view only) | devnull |
| id | Account id of the devnull character (view only) | 0 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| muted | Is the player mail muted? | No |
| notified | Has the player been notified of their mute? | 1 |
| numdays | How many days the player has been muted (-1 = not counting) | -1 |
| length | How long the mute will last | 0 |

## Hooks
- `bioinfo`: moderator mute/unmute/notify navs and actions.
- `footer-popup`: deletes mail sent to the dummy account.
- `mailfunctions`: rewrites the recipient for muted senders.
- `newday`: mute countdown.
- `process-create`: optional new-character mute.
- `superuser`: grotto navs.

## Database & files
Inserts and deletes a row in `accounts` (the dummy character); deletes rows from `mail`. No tables of its own. The `download` URL (geocities) is dead.

## Notes
- **Bug:** the setting is declared as `newbie length` (with a space) but read as `newbielength`, so new-character mutes get length 0, which means **permanent**.
- The notification sent from the bio page and on character creation uses `numdays` (a number) as the mail body instead of the `message` setting.
- In the grotto Unmute, `set_module_pref("numdays" -1, …)` is a typo, so `numdays` is not reset (the mute is still lifted).
- The `notified` pref is declared with `.bool` instead of `,bool`.
- `antispam_run()` has no superuser check (relies on the grotto navs). The POSTed login goes into SQL unescaped (admin-only injection on modern PHP).
- The dummy account is created with a plain-text password and a raw `superuser` value of 2097152; it cannot be logged into because core compares hashed passwords.
- Defines global helper functions `how_many_names()` and `how_many_mails()`, which could clash with other modules.
