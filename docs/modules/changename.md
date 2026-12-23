# Name Change module

`classic-lotgd/changename.php` · **Category:** Administrative · **Version:** 1.13 · **Author:** Shannon Brown
**Requires:** None

## Summary
Moderator tool for forcibly renaming players with inappropriate names to a numbered placeholder (e.g. "NewName12"), mailing them the reason, and reverting the rename later if needed. Access is granted per account with the `canchange` pref.

## Resurrection compatibility
**Not planned for conversion.** `changenamealert` needs this module and is not planned either, so both stay unconverted.

## What it does
- **Entry points (only for accounts with `canchange`):** "Check Most Recent Names" in the comment moderation page's Other nav, and "Rename player" at the bottom of any character bio.
- **Review list:** shows the 10 newest accounts (ending at the newest player id, or a range the moderator sets). Each row shows the name (linked to the bio) and a Rename button. Players with dragon kills or already renamed by this module show no button. Navs step back 10 accounts at a time.
- **Rename:** the moderator ticks one or more reasons, each with optional details: foul language, drugs, unearned title, staff impersonation, excessive violence, advertising, other. A preview of the system mail follows; the moderator must tick a confirm box and press Confirm. The new name is `basename` + next number (`addcount` is incremented), keeping the player's title. The player receives a "Name Change" mail asking them to petition for a new name within five days or risk deletion. A debug log entry is written for both accounts.
- **Recently renamed:** lists players renamed by this module who have not yet changed name again, with date, former name, renamer and reason, each with a Revert button. Revert restores the former name and sends a "Name Revert" apology mail.
- History entries are purged automatically when the account is deleted or its name changes again.
- Pair with `changenamealert` to lock out renamed players who ignore the mail.

## Settings
| Setting | Description | Default |
|---|---|---|
| basename | Base for new names | NewName |
| addcount | Number appended to the last new name | 0 |
| history | Rename history (serialized, view only) | (empty) |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| lastplayer | End of the account-id range this moderator last examined | (blank) |
| canchange | Can this user change names | 0 |

## Hooks
- `header-moderate` – adds "Check Most Recent Names" for permitted users.
- `bioend` – adds "Rename player" on bios for permitted users and remembers which player.

## Database & files
None of its own; updates `accounts.name`. Preview uses images `../images/uscroll.GIF` and `../images/lscroll.GIF` (relative paths that likely do not resolve).

## Notes
- `check_su_access` is commented out; the run page relies only on the nav links being limited to `canchange` users.
- Hardening (staff-only input): the posted `acctid` and the new name go into SQL unescaped. Reverting to a former name that contains an apostrophe would break the UPDATE.
- Revert looks for a history key `formerbasename` but stores `formerbase`, so it always restores the full stored former name (including the title at rename time). If the account is not in history, `$formerbase`/`$userhistory` are undefined.
- Uses undeclared prefs `viewplayer` and `curname`.
- Reasons containing a backslash are rejected.
