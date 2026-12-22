# Staff Primer (Book)

`classic-lotgd/book_staffinfo.php` · **Category:** Library · **Version:** 1.0 · **Author:** Chris Vorndran (WebPixie template)
**Requires:** library (checked at install)
**Source:** lotgd-archivist/1.x_modules (misc_wayback)

## Summary
A staff-only "book" in the Library where the admin can write an introduction and up to eleven staff rules.

## Resurrection compatibility
**Not planned for conversion.** I decided not to convert this one.

## What it does
- Adds **Staff Primer** under "Book Shelf" in the library, only for users with any superuser flag other than SU_DOESNT_GIVE_GROTTO.
- Pages: Opening (the `begin` text) and Rule One to Rule Eleven, each showing the matching setting. Text is written in the module settings.

## Settings
| Setting | Description | Default |
|---|---|---|
| begin | Opening text of the primer | (empty) |
| rule1 … rule11 | Text of rules one to eleven | (empty) |

## Player preferences
None.

## Hooks
- `library` – adds the book nav for staff.

## Database & files
None.

## Notes
- Part of Sichae's "librarypack"; the repo's `modules/library.php` is a different file but still fires the `library` hook and has `op=shelves`.
- The run function does not re-check staff status; access relies on the nav only being offered to staff.
