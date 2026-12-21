# Bingo Book

`classic-lotgd/bingobook.php` · **Category:** Mail · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** None
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
A personal "enemies list" (the Naruto Bingo Book) reached from the mail popup. Players add other characters with a private comment and can see at a glance whether they are online, alive and where they are. It skips forced navigation, which makes its SQL injection bugs directly exploitable.

## Resurrection compatibility
**Not planned for conversion.** An enemies list with SQL injection and cross-site scripting holes in its URLs.

## What it does
- The mail window gets a **[Bingo Book]** link.
- **List:** every entry with name (link to write mail), logged in yes/no, location, alive yes/no, entry date, comment, and **Change comment** / **Remove** links.
- **Add Entry:** search by name (letters matched loosely in order), then **Add** a player with an optional comment.
- Deleting a character removes all entries by and about them.
- The `bingobook_addon` module lets players ask the bartender who has them in their book.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| bingo | Bingo Book of this user (unused) | (empty) |

## Hooks
- `mailfunctions` – link in the mail window.
- `delete_character` – deletes the character's entries.

## Database & files
- Creates table `bingobook` (id, userid, bingoid, entrydate, comment; unique userid+bingoid). Not dropped on uninstall.
- `modules/bingobook/func.php` – data functions; `bingobook_list.php`, `bingobook_search.php`, `bingobook_addentry.php`, `bingobook_changecomment.php`, `bingobook_remove.php` – one file per page; `devil.gif` – image shown after adding.

## Notes
- **Security:** the module sets `override_forced_nav`, so every URL value is attacker-controlled:
  - `ac` goes unquoted into SQL in remove (`WHERE acctid=$ac`, `DELETE … WHERE bingoid=$ac AND userid=…`) and in change-comment (`bingobook_getcomment`), allowing SQL injection by any logged-in player (e.g. deleting other players' entries or reading data).
  - `ac` is echoed unescaped into the form action and a hidden input on the add/change pages (reflected XSS via a crafted link).
  - `op` is used to build both an include path (`modules/bingobook/bingobook_$op.php`) and a function name (`bingobook_$op`); unknown values cause fatal errors and it is an unsafe pattern.
- The search name (POST) is inserted unescaped into a `LIKE` clause (SQL injection).
- The stored comment is printed raw inside the change-comment textarea.
- `addentry` does not check that the posted `bingoid` is a real, different account.
