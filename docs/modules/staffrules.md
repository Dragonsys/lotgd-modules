# Staff Rules

`classic-lotgd/staffrules.php` · **Category:** Rule Modules · **Version:** 1.1 · **Author:** Christopher King
**Requires:** None
**Source:** staffrules.zip from dragonprime-reborn.ca

## Summary
A page in the superuser grotto listing up to ten staff rules and ten notes, entered by the admin in the module settings.

## Resurrection compatibility
**Not planned for conversion.** It only lists staff rules typed into its settings on a grotto page.

## What it does
- Adds **Specials > Staff Rules** to the superuser grotto.
- The page shows "The Staff Rules", then each non-empty rule ("Rule N."), then a "Notes" heading and each non-empty note, a divider and a "Last Updated" line. Links back to the village and to refresh.

## Settings
| Setting | Description | Default |
|---|---|---|
| Rule, Rule2 … Rule10 | Staff rules 1–10 | (empty) |
| add, add2 … add10 | Notes 1–10 | (empty) |
| topblurb | Blurb at top | (empty) |
| midblurb | Middle blurb | (empty) |
| botblurb | Blurb at bottom | (empty) |
| lastupdate | Last updated text | (empty) |

## Player preferences
None.

## Hooks
- `superuser` – grotto link.
- Provides hook `staffrules` (called at the top of the page).

## Database & files
None.

## Notes
- The top, middle and bottom blurb settings are never loaded into their variables, so they are never shown.
- The "Notes" heading only appears if Note 1 is filled in.
- The page has no permission check of its own; it counts on the link only appearing in the grotto.
