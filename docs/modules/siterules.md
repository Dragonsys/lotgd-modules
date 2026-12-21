# Site Rules

`classic-lotgd/siterules.php` · **Category:** Rule Modules · **Version:** 1.4 · **Author:** Christopher King
**Requires:** None
**Source:** Module Packs__modules_all.zip from dragonprime-reborn.ca

## Summary
A simple "The Law" page listing up to 10 rules and 15 notes typed into the module settings, linked from the village.

## Resurrection compatibility
**Not planned for conversion.** It only lists rules typed into its settings on one page.

## What it does
- Adds **Other > Site Rules** to the village nav.
- The page shows, in order and skipping empty ones: the top blurb, Rule 1-10, the middle blurb, Note 1-15, the bottom blurb, and a centred "Last Updated" line. Then a link back to the village.
- All text is entered in the module settings (colour codes allowed).

## Settings
| Setting | Description | Default |
|---|---|---|
| Rule, Rule2 ... Rule10 | Rule texts 1-10 | empty |
| add, add2 ... add15 | Note texts 1-15 | empty |
| topblurb | Blurb at top | empty |
| midblurb | Middle blurb | empty |
| botblurb | Blurb at bottom | empty |
| lastupdate | Last updated text | empty |

## Player preferences
None.

## Hooks
- `village`: Site Rules link. (The handler also has a case for `index`, but the module never registers that hook, so it does not appear on the login page.)
- Provides hook `siterules` on the rules page.

## Database & files
None.

## Notes
- `$op` is never read from the request, so it is always empty and the page always shows; harmless.
- The page always returns to `village.php`, even if the player came from elsewhere.
