# Enhanced Keyboard Navigation

`classic-lotgd/enhancedkeyboardnav.php` · **Category:** Navigation · **Version:** 0.6 · **Author:** IonSprite
**Requires:** None
**Source:** lotgd-archivist/1.x_modules (own_modules)

## Summary
Optional per-player JavaScript helpers: move between nav links with the arrow keys, and press Escape to leave a text box. Licensed CC BY-NC-SA 4.0.

## Resurrection compatibility
**Not planned for conversion.** The whole module is inline JavaScript key handling, which Resurrection refuses.

## What it does
- Both features are off by default; players turn them on in Preferences.
- **Arrow key nav** (`arrowkeyNav.js`): builds a list of nav sections from the `a.nav` links. Up/Down move focus through links (wrapping into the next/previous section), Left/Right jump between sections, Enter follows the focused link. Arrow keys are ignored inside inputs and text areas and when Alt is held. It also re-implements single-key hotkeys: pressing a letter clicks the nav link with that `accessKey`.
- **Escape unfocus** (`escapeUnfocus.js`): pressing Escape in an input or textarea removes focus, so hotkeys work again.
- The header notes the "classic" skin does not work.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| user_arrowkeynav_on | Enable navigation via arrow keys | 0 |
| user_escape_unfocus | Press Escape to unfocus the current text box | 0 |

## Hooks
- `everyfooter`: outputs the `<script>` tags for the enabled features.

## Database & files
`modules/enhancedkeyboardnav/arrowkeyNav.js`, `modules/enhancedkeyboardnav/escapeUnfocus.js` (loaded by the browser from that path).

## Notes
- Both scripts assign `document.onkeydown`. The arrow script sets it on `DOMContentLoaded`, after the deferred Escape script ran, so with both prefs on the Escape feature is overwritten and does not work.
- The arrow script replaces the core hotkey handler with its own. On a page with no `a.nav` link, `getNavTree()` throws an error.
