# Unclean Commentary Tracker

`classic-lotgd/unclean.php` · **Category:** Administrative · **Version:** 0.23 · **Author:** dying
**Requires:** None

## Summary
A moderation aid that records text caught by the bad-word filter. Recent hits are listed on the bad-word editor page, and each player's count and last filtered text are shown on their bio to comment moderators.

## Resurrection compatibility
**Not planned for conversion.** It sends staff to the bad-word editor (`badword.php`), which moves into `staff/` in game 2.0.0 with no redirect from the old address, so its link would break. I'm not keeping it going, and I removed the converted copy.

## What it does
- Whenever the core censor runs on input that trips the filter (except on `logdnet.php`), the module:
  - adds an entry "[player name] (page) {village} text" to a shared history of the last `maxhistory` items;
  - stores the raw text as the player's `usercomment`;
  - adds 1 to the player's `filthiness` count.
- On the bad-word editor (`badword.php`), lists the history newest first. Unless `hidenav` is set, adds "Clear Most Recent Comment" to remove the newest entry.
- On a bio, users with `SU_EDIT_COMMENTS` see "Filter Trips" and "Last Unclean Comment" for that player.

## Settings
| Setting | Description | Default |
|---|---|---|
| hidenav | Hide nav to clear most recent comment | No |
| maxhistory | Maximum number of comments to keep in history | 5 |
| comments | History (serialized array, view only) | (empty) |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| filthiness | How many times this user has tripped the filter | 0 |
| usercomment | Last unclean comment | (empty) |

## Hooks
- `censor`: records the filtered text.
- `header-badword`: shows and prunes the history on the bad-word editor.
- `biostat`: shows the counter and last text to comment moderators.

## Database & files
None.

## Notes
- The prefs note says the counter does not increment for users with `SU_EDIT_COMMENTS`, but the code has no such check; staff are counted too.
- The `censor` hook can fire for any censored input, not only commentary, so entries may come from other pages.
- With `maxhistory` set to 1 the history is emptied before each new entry is added, so it still keeps the latest one; with 0 nothing is kept.
