# Author's Alcove (Book)

`classic-lotgd/book_authorguide.php` · **Category:** Library · **Version:** 1.0 · **Author:** Script by WebPixie
**Requires:** library (checked at install)
**Source:** lotgd-archivist/1.x_modules (misc_wayback)

## Summary
A one-page "book" for the Library module telling players they can submit their own stories or poems by petition.

## Resurrection compatibility
**Not planned for conversion.** I'm not converting the Author's Alcove.

## What it does
- Adds **Author's Alcove** under "Book Shelf" in the library.
- Shows a notice from "Lord Gelting, Librarian" inviting players to submit stories or poems via "Petition for Help", then a link back to the shelves.

## Settings
None.

## Player preferences
None.

## Hooks
- `library` – adds the book nav.

## Database & files
None.

## Notes
- Part of Sichae's "librarypack"; it expects that pack's `library.php`. The repo has a different `modules/library.php`; it does fire the `library` hook on its shelves page and accepts `op=shelves`, so the book should still attach. Install refuses if `library` is not installed.
