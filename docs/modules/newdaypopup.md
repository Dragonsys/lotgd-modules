# New Day Pop-Up

`classic-lotgd/newdaypopup.php` · **Category:** General · **Version:** 1.5 · **Author:** MaZice
**Requires:** None
**Source:** newdaypopup.zip from dragonprime-reborn.ca

## Summary
Opens a pop-up window at each player's new day, showing either an admin-chosen URL or an admin-written text (MotD style) with an optional image.

## Resurrection compatibility
**Not planned for conversion.** Opens a pop-up window (optionally of another site's page) with inline JavaScript, which Resurrection refuses.

## What it does
- At new day, outputs JavaScript that opens a pop-up: the `link` URL (720x560) if `tol` = Use Link, or the module's own page (620x460) with `title`, `text` and optional image `images/notices/<img>` placed at top or bottom.
- Skipped on resurrection new days unless `resnd`, and on dragon-kill new days unless `dknd`.

## Settings
| Setting | Description | Default |
|---|---|---|
| tol | Show text (1) or use own link (2) | (none) |
| link | Link to show in the pop-up | (empty) |
| text | Text to display (HTML and color codes allowed) | (empty) |
| title | Pop-up title | (empty) |
| showimg | Show image? | 0 |
| img | Image file name in `images/notices/` | (empty) |
| tob | Image at top (1) or bottom (2) | (none) |
| dknd | Show at dragon-kill new day? | 0 |
| resnd | Show at resurrection new day? | 0 |

## Player preferences
None.

## Hooks
- `newday`: emits the pop-up script.

## Database & files
Optional image in `images/notices/` (not included).

## Notes
- Sets `override_forced_nav`; the run page takes no input, so this is harmless.
- `addnav("runmodule.php?module=newdaypopup")` is missing the empty label argument, so it adds a stray nav heading with the URL as text instead of allowing the link.
- When `showimg` is off (or `tob` is Bottom) the else branch still outputs the `<IMG>` tag, so with `showimg` off a broken image appears under the text.
- Browsers' pop-up blockers will often stop the window.
