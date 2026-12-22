# Fixnavs in petitions

`classic-lotgd/petitionfixnavs.php` · **Category:** Administrative · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** None
**Source:** petitionfixnavs.zip from dragonprime-reborn.ca

## Summary
Adds one-click "fix navs" buttons to the petition viewer for the common "I'm stuck on a page" petition, plus "close and next" shortcuts.

## Resurrection compatibility
**Not planned for conversion.** It only adds fix-navs and close-and-next buttons to the petition viewer, so I'm leaving it out.

## What it does
When staff view a petition (`viewpetition.php?op=view`), the Navigation section gets:
- **Fix this users navs**: clears the petition author's `allowednavs` and `specialinc`, deletes their saved page output (`accounts_output`), posts "/me has fixed this users navs" in the petition's comments, mails the author, and returns to the petition.
- **Close and next** (if there is a later petition with the same status): sets the petition to Closed, adds a comment, and opens the next one.
- **Fix, close and next**: both of the above.

## Settings
None.

## Player preferences
None.

## Hooks
- `footer-viewpetition`: adds the navs.

## Database & files
Updates `petitions` and `accounts`, deletes from `accounts_output` (a 1.1.1+ core table), writes to the `pet-<id>` commentary section.

## Notes
- The run page has no superuser check of its own; it relies on the navs only being offered in the petition viewer.
- `$statuses` is undefined in the hook (unused result).
- The author id is used unquoted in SQL (it comes from the petitions table).
