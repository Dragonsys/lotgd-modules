# MotD JS Popup

`classic-lotgd/motd_js_popup.php` · **Category:** General · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** None
**Source:** NB-Core/modules (general)

## Summary
Opens the Message of the Day in a modal popup on the village page when there is a MoTD the player has not read yet.

## Resurrection compatibility
**Not planned for conversion.** Inline JavaScript that needs jQuery and scripts from a CDN, which Resurrection refuses.

## What it does
- On every village page it checks the newest MoTD entry. If it is newer than the player's `lastmotd`, it loads the jquery-modal plugin from cdnjs and opens `motd.php` in a modal dialog (fade 1 second, closing only with the close button).
- Reading the MoTD in `motd.php` updates `lastmotd` as usual, so the popup stops once the player has seen it.

## Settings
None (only an empty title row).

## Player preferences
None.

## Hooks
- `village`: checks for an unread MoTD and outputs the popup script.

## Database & files
- Reads the `motd` table (one query per village page).
- External files: `https://cdnjs.cloudflare.com/ajax/libs/jquery-modal/0.9.1/jquery.modal.min.js` and `.min.css`.

## Notes
- Needs jQuery already loaded by the page template; the module does not load it. Without jQuery the script errors and nothing happens.
- Loads third-party scripts from a CDN without Subresource Integrity, and a strict Content Security Policy will block them.
- The `pageinit` handler is a jQuery Mobile event and never fires with plain jQuery; the popup opens through the direct `.modal()` call instead.
