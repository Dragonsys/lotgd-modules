# Deputy Moderator

`classic-lotgd/deputymoderator.php` · **Category:** Administrative · **Version:** 0.1 · **Author:** dying
**Requires:** None

## Summary
Lets staff deputize ordinary players to delete comments in one specific commentary area, without giving them grotto access. Every deletion goes into a review queue where moderators can validate or restore it.

## Resurrection compatibility
**Not planned for conversion.** The junior moderator module is derived from this one and is not planned either, so both stay unconverted.

## What it does
- **Deputizing:** someone with user-editor access sets the player's `area` pref to a commentary section name (for example `gardens` or `village-Elf`). One area per deputy.
- **Deputy screen:** deputies get "Deputy Duties > Moderate (<area>)" in every village and in the Shades (the nav is unblocked even if other modules block navs). The screen lists the last `numcomments` comments in that area, oldest first, each with a Delete button, plus a talk form that allows 500 posts so deputies can bypass post limits.
- **Deleting:** the comment row and its author's name/clan are saved in the `toreview` setting, then the comment is deleted and the area cache cleared.
- **Review (Superuser > Actions > "Review Deputy Actions"):** lists deleted comments, newest first. Each can be **validated** (copied into the core `moderatedcomments` table with the reviewing moderator's id) or **restored** (reinserted into `commentary` with its original id and date). Reviewed entries stay listed for 5 days, then are pruned when the page is loaded.
- Provides `deputymoderator_deputized($acctid)` for other code to check whether a player is a deputy.

## Settings
| Setting | Description | Default |
|---|---|---|
| numcomments | Limit to number of recent comments retrieved for deputies (0-500) | 100 |
| toreview | Comments deleted by deputies that have not been reviewed yet (view only, serialized) | (empty) |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| area | Commentary area for which the player has delete privileges (blank = not a deputy) | (empty) |

## Hooks
- `village` — adds the deputy's Moderate nav.
- `shades` — same nav while dead.
- `superuser` — adds "Review Deputy Actions" for users with SU_AUDIT_MODERATION.

## Database & files
No tables of its own. Writes to core `commentary` and `moderatedcomments`. The review queue is stored as one serialized module setting.

## Notes
- Security: the comment id comes from a hidden POST field and is never checked against the deputy's `area`, so a deputy can edit the form and delete any comment in any section. The value is also put into SQL in quotes without escaping or casting (SQL injection by a deputy).
- The `delete`, `validate` and `restore` actions run before the page's permission checks; they rely on core nav checking (the forms are only offered to deputies or staff).
- The grotto nav requires SU_AUDIT_MODERATION, but the review page itself checks SU_EDIT_COMMENTS.
- The source file is not UTF-8 (Windows-1252 characters in comments).
