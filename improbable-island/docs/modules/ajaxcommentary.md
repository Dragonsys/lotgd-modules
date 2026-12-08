# AJAX Commentary

`improbable-island/modules/ajaxcommentary.php` · **Category:** Commentary · **Version:** 1.21 · **Author:** Nicholas Moline, Petko Bossakov
**Requires:** None
**Source:** lotgd-archivist/Improbable-Island

## Summary
Live-updating chat: commentary areas refresh themselves every few seconds and new posts are sent without reloading the page. This copy is only the module half; it needs a core-level `ajaxcommentary.php` endpoint and `js/prototype.js`, neither of which is in this repo.

## What it does
- For players with the `user_useajax` preference on (default yes), every commentary area gets JavaScript that polls `ajaxcommentary.php` every `timeout` seconds (default 15) and replaces the commentary display with the returned text.
- Posting a comment is sent by AJAX POST to the same endpoint; if that fails the normal form is submitted instead.
- After 5 minutes without posting, polling stops and a "Live Update stopped due to inactivity, click here to reactivate it" link appears.
- Disabled on `moderate.php` and when the page is being scrolled back (`comscroll` in the request).
- Players who use screen readers are told to turn the preference off.

## Settings
| Setting | Description | Default |
|---|---|---|
| timeout | Refresh interval (seconds) | 15 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| user_useajax | Use the Live Chat System (select No for screen readers) | 1 |
| location | Last commentary URL (internal) | (empty) |

## Hooks
- `everyheader` – clears the stored `location`.
- `viewcommentaryheader` – stores the current URL and prints the polling JavaScript.
- `viewcommentaryfooter` – starts the polling timer from `$session['lastcommentid']`.
- `commentarytalkline` – adds the AJAX post function and an `onsubmit` handler to the comment form (`$args['formline']`).

## Database & files
- Needs the root-level `ajaxcommentary.php` (from the original download at `http://bossakov.eu/uploads/logd/ajaxcommentary.zip`) and `js/prototype.js`. Neither file is bundled here.
- No tables.

## Notes
- Depends on core hooks and fields that stock 1.1.x does not have: `viewcommentaryheader`, `viewcommentaryfooter`, `commentarytalkline`, the element IDs `commentarydisplaydiv` / `commentaryformcontainer` / `inputinsertcommentary` / `previewtext`, and `$session['lastcommentid']`. These come from Improbable Island's modified `lib/commentary.php`.
- Responses are parsed with JavaScript `eval()`, so the endpoint must be trusted to return clean JSON.
- Any security of the chat depends on the missing `ajaxcommentary.php`, which cannot be reviewed here.
