# About Your Site

`classic-lotgd/aboutyou.php` · **Category:** Administrative · **Version:** 1.02 · **Author:** DaveS
**Requires:** None
**Source:** aboutyou1.zip from dragonprime-reborn.ca

## Summary
Adds up to three admin-written info pages linked from the login page, for things like rules or server information.

## Resurrection compatibility
**Not planned for conversion.** It only adds up to three static info pages to the login page.

## What it does
- On the home/login page, adds an "Other Info" heading with up to three links. A link appears when its `addnavN` setting is filled in.
- Each link opens a page with the header `headerN` and the body text `textN` (colour codes allowed), plus a "Login Page" link back.
- Logged-out visitors can view these pages (`allowanonymous`).

## Settings
| Setting | Description | Default |
|---|---|---|
| addnav1 / addnav2 / addnav3 | Nav link text for page 1/2/3 | (empty) |
| header1 / header2 / header3 | Page header for page 1/2/3 | (empty) |
| text1 / text2 / text3 | Page text for page 1/2/3 | (empty) |

## Player preferences
None.

## Hooks
- `footer-home`: adds the links.

## Database & files
None.

## Notes
- `op` is used only to choose which of this module's settings to show, so anonymous access to it is harmless.
