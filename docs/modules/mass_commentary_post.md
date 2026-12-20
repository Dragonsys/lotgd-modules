# Mass Commentary Post

`classic-lotgd/mass_commentary_post.php` · **Category:** Administrative · **Version:** 1.0 · **Author:** Chris Vorndran
**Requires:** None
**Source:** NB-Core/modules, _old_dragonprime_snapshot (mass_commentary_post.zip)

## Summary
A superuser tool that posts one comment, as the admin, into every commentary section that has ever been used. Useful for server-wide announcements in chat areas.

## Resurrection compatibility
**Not planned for conversion.** It posts into every chat room without asking for confirmation.

## What it does
- **Superuser grotto** (players with `SU_EDIT_USERS`): "Mass Commentary Post" under Actions.
- The page shows a single text field (max 255 characters) and a Post button. On submit it selects every distinct `section` from the `commentary` table and inserts the text into each one as a raw comment authored by the current admin.
- There is no preview or confirmation; the form is shown again only when the field is empty.

## Settings
None.

## Player preferences
None.

## Hooks
- `superuser`: grotto link for `SU_EDIT_USERS`.

## Database & files
- Reads `commentary` (distinct sections) and writes to it through core `injectrawcomment()`.

## Notes
- "Every section" includes everything that ever had a comment: clan halls, private or module sections, petition/moderation-type sections and so on, not just public chat.
- Repeated submits (reloading the result page) post again to every section.
- The posted text is passed on as typed; the module does no escaping or length check of its own, so safety depends on the core's `injectrawcomment()`. Only admins with `SU_EDIT_USERS` reach the page, and the run function does not re-check that flag (it relies on the grotto nav).
