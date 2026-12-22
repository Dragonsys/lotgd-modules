# Admin News Item Creator

`classic-lotgd/newnews.php` · **Category:** Administrative · **Version:** 1.0 · **Author:** Jason Still
**Requires:** None
**Source:** newnews10.zip from dragonprime-reborn.ca

## Summary
A Grotto tool for staff to post a custom entry into the Daily News, dated today or any other date.

## Resurrection compatibility
**Not planned for conversion.** It lets staff post a custom Daily News entry, as `admnews` also does, and neither is planned.

## What it does
- "Add News Item" appears under Actions in the Grotto for any account with a non-zero `superuser` value.
- The form takes the news text (color codes allowed, newlines converted), an optional date (any `strtotime()` format; empty = today) and a "Preview" checkbox. Preview shows the formatted text and the form again; otherwise the item is inserted into the `news` table.

## Settings
None.

## Player preferences
None.

## Hooks
- `superuser`: Grotto link.

## Database & files
Inserts rows into the core `news` table (`newstext`, `newsdate` only).

## Notes
- The POSTed news text is put into the INSERT without escaping, so quotes break the insert and a staff member could inject SQL. Any superuser flag is enough to see the link.
- The run page does not check superuser rights itself; only the game's forced navigation keeps other players out.
- The news text is also used as an `output()` format string, so `%` characters can break the preview.
