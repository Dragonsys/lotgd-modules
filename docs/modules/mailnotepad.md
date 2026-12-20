# Mailnotepad

`classic-lotgd/mailnotepad.php` · **Category:** Mail · **Version:** 1.01 · **Author:** Oliver Brendel
**Requires:** None
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
Adds a "Mail Notepad" tab to the mail popup with two free-text notepads the player can save.

## Resurrection compatibility
**Not planned for conversion.** Notepads that have nothing to do with mail.

## What it does
- The mail window gets a "Mail Notepad" tab, with links back to the post office.
- The page shows two resizable text areas (Notes 1, Notes 2). Saving stores them in the player's prefs and shows "Saved!".

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| comment_0 | Notes | (empty) |
| comment_1 | Notes | (empty) |

## Hooks
- `mailfunctions`: adds the tab.

## Database & files
None beyond module prefs.

## Notes
- Sets `override_forced_nav` and defines `OVERRIDE_FORCED_NAV` when the file loads. This is harmless here, since the only inputs are the player's own notes.
- It prints `$session['message']` if set, then clears it, which can show a leftover message from another page.
