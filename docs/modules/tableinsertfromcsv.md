# Insert into tables from CSV

`classic-lotgd/tableinsertfromcsv.php` · **Category:** Administrative · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** None
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
A staff tool that fetches a semicolon-separated file from a URL and inserts every line as a row into any database table. Powerful and unsafe; only enable it for fully trusted admins, and preferably not at all.

## Resurrection compatibility
**Not planned for conversion.** It can read any local file.

## What it does
- Adds "Insert csv statements" to the grotto for users with the Edit Users flag or the `hasaccess` pref.
- The page has two fields: the URL of the CSV file and the table name (without prefix). On submit it reads the file, checks that the table exists, and builds one `INSERT INTO` (or `REPLACE INTO` if the user's `statements` pref is set) with one row per line, splitting each line on `;`. Numeric values are inserted as-is, others quoted with `addslashes()`. The full SQL is printed, then "Okay" or "Failed".
- No column list is used, so each line must contain a value for every column in order.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| hasaccess | User may use the tool even without Edit Users | 0 |
| statements | Use REPLACE INTO instead of INSERT INTO | 0 |

## Hooks
- `superuser` – adds the grotto link for permitted users.

## Database & files
Writes to whatever table is named. Fetches the given URL with core `pullurl()`.

## Notes
- The `description` in getmoduleinfo ("YOMs for help in a comment section to all online moderators") is copied from another module and wrong.
- Security: the posted table name goes into `DESCRIBE` and `INSERT` unescaped (SQL injection, though only by permitted staff). `pullurl()` uses PHP `file()`, so a local path such as `dbconnect.php` is accepted, and the module prints the built SQL, which reveals that file's contents (database credentials) to the user. It also lets the server fetch arbitrary URLs. The run function never checks access itself; only the grotto link is restricted.
- Uses `each()`, removed in PHP 8; the module fails there.
- Any table can be written to, including `accounts`; with REPLACE rights existing rows can be overwritten.
