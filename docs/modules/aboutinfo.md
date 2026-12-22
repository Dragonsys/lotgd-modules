# About Page Server Info

`classic-lotgd/aboutinfo.php` · **Category:** General · **Version:** 1.01 · **Author:** Chris Vorndran
**Requires:** None
**Source:** aboutinfo.zip from dragonprime-reborn.ca

## Summary
Lets the admin add free text (with HTML and colour codes) to the game's About page without editing `about.php`.

## Resurrection compatibility
**Not planned for conversion.** The game's About page already has a field for the operator's own text.

## What it does
- When `info` is not empty, its text is shown on the About page. Line breaks become `` `n``.
- HTML is output raw. The settings note asks you to use single quotes for image `src` attributes.

## Settings
| Setting | Description | Default |
|---|---|---|
| info | Server info text shown on the About page (textarea) | (empty) |

## Player preferences
None.

## Hooks
- `about`: prints the text.

## Database & files
None.

## Notes
- The text is output as raw HTML, so only trusted admins should edit it.
- The info array uses the key `allow_anonymous` (core reads `allowanonymous`). This has no effect because the module has no run page.
