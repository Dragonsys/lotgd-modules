# Angular Chat

`classic-lotgd/ngchat.php` · **Category:** Gameplay · **Version:** 0.0.1 · **Author:** Stephen Kise
**Requires:** Legend of the Blue Dragon core with its API module and AngularJS; see Notes
**Source:** lotgd-archivist/lotbd-modules (src)

## Summary
An experimental AngularJS replacement for the commentary box: it loads the current section plus a global OOC section through an API endpoint and posts, edits and deletes comments without page reloads. Written for Legend of the Blue Dragon and unfinished; it will not run on stock 1.1.x.

## Resurrection compatibility
**Not planned for conversion.** I'm leaving this experimental chat box out of Resurrection Enhanced.

## What it does
- Where a commentary area appears (except `moderate.php`), it outputs an Angular `commentary` controller block with the comment list, a textarea, Submit and Refresh buttons, and hides the core commentary output. Superusers with SU_EDIT_USERS get an [X] delete link per comment.
- The browser script (`modules/ngchat/js/ngchat.js`, Angular module `LOTBD`) polls `runmodule.php?module=api&mod=ngchat&act=fetchCommentary` (every 100 seconds, stopping after 120 polls unless refreshed) and posts to `act=sendCommentary` / `act=removeComment`.
- Fetch returns the last 10 comments of section `globalooc` and the last 25 of the player's current section; deleted comments are hidden unless the viewer has SU_EDIT_COMMENTS. Each fetch also updates the player's `laston`.
- Posting inserts into the section stored in the session; with a comment id it edits a comment (author or SU_EDIT_COMMENTS only). Deleting sets a `deleted` flag.
- Copy `modules/ngchat/js/ngchat.js` to `modules/js/ngchat.js`, which is where the `javascript` hook loads it from. AngularJS itself must be loaded by the theme or another module (the install comment mentions a "DraNGon" module).

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| in_chat | Is this user in chat? | 0 |

## Hooks
- `api` – registers `fetchCommentary`, `sendCommentary`, `removeComment`.
- `javascript` (priority 100) – adds the script tag.
- `blockcommentarea` – outputs the Angular chat block and allows bio links of online players.
- `everyheader-loggedin` – clears `in_chat` when leaving chat (except on bio.php).
- `everyfooter-loggedin` (priority 1) – closes the hidden wrapper.

## Database & files
Uses the core `commentary` table, plus a `deleted` column that stock 1.1.x does not have. `modules/ngchat/js/ngchat.js` (see above).

## Notes
- **Blue Dragon only:** the `api` and `javascript` hooks, the `api` module endpoint, and the `commentary.deleted` column are not in stock 1.1.x.
- In `blockcommentarea`, `$accounts` is never defined, so the online-players query fails.
- `ngchatRemoveComment()` checks a never-set `$commentid` and the misspelled constant `SU_EDIT_USER` (fatal "undefined constant" on PHP 8); deleting does not work as written.
- Comment text is escaped with `addslashes()` after `comment_sanitize()`; the section comes from the session, not from the request.
