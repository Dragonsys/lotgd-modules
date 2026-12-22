# Great Library

`classic-lotgd/greatlibrary.php` · **Category:** Village · **Version:** 0.23 · **Author:** Danny Moules (Rushyo)
**Requires:** None
**Source:** lotgd-archivist/1.x_modules (rushyo_modules)

## Summary
A village library where players write books, read other players' books and "check out" copies they can read from the stats panel. Licensed CC BY-NC-SA 2.0 UK. The write/revise forms are open to SQL injection.

## What it does
- "Great Library" (name from `libraryname`) link in the village tavern nav section.
- **Entrance:** Browse the books; "Write your own book" (hidden if `adminonly` is on); a sign on the writing room says who may write.
- **Browse:** every book in title order with "written by <author>".
- **Write:** a form with title and contents. On submit the book is stored with the author's id and name. With `discworld` on, the orangutan librarian (Terry Pratchett reference) shelves it and offers "Thank you Mr. Monkey!".
- **Read:** shows title, author and text. The author can "Revise this book" (edit and resubmit). With `allowcheckout` on, readers can "Check out" or "Replace" a copy.
- **Carried books:** each checked-out book appears under "Books Carried" in the stats panel with a "Read" link that works from anywhere.
- **Burn all copies** (staff with superuser flag 16, SU_EDIT_COMMENTS): after a confirmation, deletes the book and all carried copies; optional news line (`publicburn`). Anyone else reaching the burn page is killed by the librarian (the page can only be reached through the navigation links).
- **Mr. Monkey:** each click on the monkey link costs 20% of max HP; the player can die (alive set to false, link to the news).

## Settings
| Setting | Description | Default |
|---|---|---|
| libraryname | Name of the library | Great Library |
| allowcheckout | Allow checking out of books | 1 |
| adminonly | Only allow admins to write books | 0 |
| nocolours | Forbid colours in book names | 0 |
| discworld | Show Pratchett references | 1 |
| publicburn | News item when a book is burned | 0 |
| usehooks | Allow execution of hooks | 1 |

## Player preferences
None.

## Hooks
- `village`: library link.
- `charstats`: "Books Carried" entries (one query on every page load).

Hooks it fires (when `usehooks` is on): `greatmodule_enter` on the entrance page, and `greatlibrary_codify` before a book is saved (return false to block). The bundled `hooks.txt` calls the second one `greatmodule_codify`, which is wrong.

## Database & files
- Creates tables `library` (BookID, Name, Content, Author, AuthorName) and `bookcarry` (Book, Owner, Name); uninstall drops both.
- Page code is split into `modules/greatlibrary/*.php` (enter, browse, write, codify, revise, republish, read, checkout, replace, burn, monkey), plus `installer.php`, `upgraderules.php` and `hooks.txt`.

## Notes
- **SQL injection (write/revise):** `codify.php` and `republish.php` escape POST `n`/`c` only with `htmlentities()` plus replacing `'` with `\'`; backslashes are left alone. A title ending in a backslash (or `\'` on older PHP) breaks out of the string, so any player who can write books can inject SQL into the INSERT/UPDATE.
- The author name and stored book name are put into later INSERTs unescaped (`codify.php`, `checkout.php`), so names with apostrophes break those queries.
- `read.php` passes the book text as part of the `output()` format string; a `%` in a book causes sprintf errors (fatal on PHP 8).
- `adminonly` checks superuser flag 16, which is SU_EDIT_COMMENTS, not "Edit Item" as the setting says. The read page sets `$boolRewrite` instead of `$boolRevise`, so the revise link is still shown when `adminonly` is on (republishing is still blocked).
- Burn confirmation text and news use undefined `$strName`/`$strBook`.
- The 0.1→0.2 upgrade `ALTER TABLE ... ( ADD COLUMN ... )` is invalid SQL.
- `libraryname` has no field type in its setting definition.
