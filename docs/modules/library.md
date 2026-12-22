# The Library

`classic-lotgd/library.php` · **Category:** Library · **Version:** 2.75 · **Author:** Chris Vorndran, original idea: Cleodelia
**Requires:** None
**Source:** librarypack.zip from dragonprime-reborn.ca

## Summary
A village library: players can read books provided by other modules ("library" add-on books) and novels written by veteran players, which staff must validate first. It also has a chat lounge and optional paid library cards.

## Resurrection compatibility
**Not planned for conversion.** I decided not to bring the library over.

## What it does
- "<Village> Public Library" in the tavern section of the village set by `libraryloc`, or in every village if `looa` is on.
- **Main hall**: Help Desk; Lounge (commentary section `clibrary`, only in `loungeloc`); Shelves (needs a library card if `ca` is on).
- **Shelves**: other modules add books through the `library` hook. "Player Written Novels" (if `allow`) lists validated books with pagination (`pp` per page) and an author index.
- **Help Desk**: buy a library card for `caco` gold (if `ca`). Players with at least `dk` DKs can submit a story (title and up to `max` characters); it waits for validation.
- **Staff**: users with the `libaccess` pref (and `allow` on) see "There are N books to validate!" on the Grotto page and a "Library Book Validation" nav. The validation page lists pending or all books, with checkboxes to validate/unvalidate in bulk, edit, delete, view content inline (if `showcon`) and "Add Book" for any author ID.
- When a character is deleted, their books are deleted.

## Settings
| Setting | Description | Default |
|---|---|---|
| allow | Allow users to send in their own books | 1 |
| dk | DKs needed before submitting a book | 25 |
| pp | Books per page | 10 |
| max | Max characters in a story | 10000 |
| showcon | Show content during validation | 1 |
| ca | Are library cards needed | 0 |
| caco | Cost of library card | 500 |
| looa | Library exists in all cities | 0 |
| libraryloc | Location of library | game's village name |
| loungeloc | Location of the library's main lounge | game's village name |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| card | Does this user have a library card | 0 |
| libaccess | Has access to library validation | 0 |

## Hooks
- `village` – library nav.
- `superuser` – validation nav for `libaccess` users.
- `header-superuser` – pending-books notice.
- `moderate` – adds `clibrary` to moderation.
- `delete_character` – deletes the character's books.
- `changesetting` – follows a village rename (for `libraryloc` only).
- Provides the `library` hook for add-on book modules.

## Database & files
Creates table `librarybooks` (bookid, authid, title, content, validated); it is dropped on uninstall. Helper files: `modules/library/case_libval.php` (validation page) and `modules/library/lib.php` (`library_add_book()` helper for other modules).

## Notes
- The per-book "Validate"/"Unvalidate" links on the validation page call `act=validate`/`act=unvalidate`, which are not handled; only the checkbox buttons work.
- Editing a book is broken: the edit handler reads the posted author ID into `$id` and then runs `... authid='$id' WHERE bookid=$id`. This updates the book whose ID equals the author ID, not the one being edited.
- "Add Book" from the staff page posts the author ID as a form field but the insert uses the URL `id` (empty), so the book gets author 0 and does not show in lists.
- `library_add_book()` in `lib.php` inserts into a non-existent column `author` (should be `authid`).
- Bulk validate/unvalidate with no boxes ticked passes null to `join()` (error on PHP 8). Checkbox keys from POST go into the SQL `IN (...)` unescaped (staff-only).
- The validation pages don't check `libaccess` themselves and depend on the Grotto nav. `$status` is undefined in the table header.
