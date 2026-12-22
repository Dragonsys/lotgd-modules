# jQuery Commentary

`classic-lotgd/jQueryCommentary.php` · **Category:** Gameplay · **Version:** 1.3.0 · **Author:** Stephen Kise
**Requires:** Legend of the Blue Dragon core (API module and helpers); see Notes
**Source:** lotgd-archivist/lotbd-modules (src)

## Summary
Replaces the page-reload commentary with a JavaScript (AJAX) chat that shows the current section's roleplay chat plus a global OOC chat, with inline edit and delete. Written for Legend of the Blue Dragon; it relies on core functions, hooks and an API endpoint that stock 1.1.x does not have, and the client-side JavaScript is not included.

## Resurrection compatibility
**Not planned for conversion.** I decided to leave the AJAX chat unconverted.

## What it does
- Wherever a commentary area is shown (except `moderate.php`), the core commentary is hidden in a `div` and replaced by a "Loading the commentary" box plus its own post form (`previewfield` textarea, "Add" button). The player's current section is stored in the `section` pref.
- Through the Blue Dragon `api` hook it exposes these calls: `getChatSection`, `setChatSection`, `postMessage`, `editMessage`, `removeMessage`, `getLastMessage`, `getChatMessages`, `getAllChatData`.
- `getChatMessages` returns 13 messages of the current section and 7 of section `global-ooc` per page, with Previous/Refresh buttons. Each line has a relative timestamp, a bio link and, for the author (or anyone with SU_EDIT_COMMENTS), a delete button; authors also get an edit button.
- Posting: a message starting with `:ooc` or `/ooc` goes to `global-ooc`. HTML is stripped with `sanitizeHTML` and logged as "bug abuse". Editing re-uses `postMessage` with an `edited` comment id.
- Each chat refresh also updates the player's `laston` and `allowednavs`, so idle chatters do not time out.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| section | Current commentary section (view only) | village |

## Hooks
- `api` – registers the API calls listed above.
- `insertcomment` – outputs the chat container and form, records the section, mutes the core output.
- `blockcommentarea` – opens a hidden `div` around the core commentary.
- `}collapse` – registered (apparently a typo), never handled.
- `everyfooter-loggedin` (priority 1) – closes the hidden `div`.

## Database & files
Reads and writes the core `commentary` table and updates `accounts.allowednavs`/`laston`. No tables of its own. Defines and fires its own hooks `chat-delete`, `chat-format`, `chat-intercept`, `chat-inserted`.

## Notes
- **Blue Dragon only:** uses `httpAllPostClean()`, `httpPostClean()`, `sanitizeHTML()`, the `api` hook (served by a separate API module), stores `allowednavs` as JSON (stock 1.1.x uses `serialize()`), and expects JavaScript functions (`incrementRP`, `removeChatMessage`, `editMessageOf`, …) that are not in this repo.
- **Security:** `postMessage` takes the target `section` straight from POST, so a player can post into any section, including the superuser grotto chat. Whether the values are SQL-safe depends on Blue Dragon's `httpAllPostClean()`; there is no escaping in the module.
- **Security:** edit permission allows editing any comment whose author is 0 (system/game messages), not only the player's own.
- The permission checks `!$session['user']['superuser'] &~ SU_EDIT_COMMENTS` (delete) and `&~ SU_GIVE_GROTTO` (section change) are mis-written: `!` binds first, so any superuser flag at all passes, not the intended one.
- `formatComment()` passes an undefined `$replaces` to `preg_replace`. `formatChatString()` is dead code with undefined variables. `getLastMessage()` sets a default row and then overwrites it with `false` when there is none.
