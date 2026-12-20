# Clan Moderation

`classic-lotgd/clanmoderate.php` · **Category:** Clan · **Version:** 1.0 · **Author:** CortalUX
**Requires:** clanoptions 1.5
**Source:** Clans__clanmoderate.zip from dragonprime-reborn.ca

## Summary
Lets clan leaders (and officers, if Clan Options allows) delete comments from their own clan hall chat, using a copy of the core moderation screen. It has serious input-handling flaws (see Notes).

## What it does
- Adds a "Moderate" link to the Clan Options admin page (`clanoptions-admin-text`).
- The moderation page lists the last 100 comments in the clan hall (`clan-<clanid>`) and any extra sections other modules add via the `clanmoderate` hook, each with a checkbox. "Delete Checked Comments" removes them; each deleted comment is copied into `moderatedcomments` (so it shows in the admin's moderation log), and if `aWarning` is on the page reminds the user that deletions are logged.
- It also has a talk form with a section drop-down so the moderator can post into the clan's sections.

## Settings
| Setting | Description | Default |
|---|---|---|
| aWarning | Show the warning string telling users that deletions are logged? | 1 |

## Player preferences
None.

## Hooks
- `clanoptions-admin-text`: adds the "Moderate" nav.

Provides the `clanmoderate` hook so other modules can list extra clan comment sections.

## Database & files
Reads/writes `commentary`, inserts into `moderatedcomments`, reads `accounts` and `clans`. Readme in `modules/clanmoderate/clanmoderate/`.

## Notes
- **Security:** the delete action takes the checkbox keys from POST (`comment[<id>]`) and joins them straight into `WHERE commentid IN ('...')` with no escaping and no check that the comment belongs to the moderator's clan. Anyone who reaches the page can delete any comment in the game by id, and the keys are an SQL injection point.
- **Security:** the talk form's `section` (and `talkline`, `schema`) are POST fields used unescaped. A moderator can post into any commentary section in the game (e.g. another clan's hall), and `section` is inserted into SQL unquoted-escaped (injection on PHP 5.4+ without magic quotes). The comment text itself is also inserted without escaping.
- No rank check in `run`; it relies on the nav from Clan Options.
- Uses `each()` (removed in PHP 8). The commentary code is an older copy of core `lib/commentary.php` and will drift from it.
