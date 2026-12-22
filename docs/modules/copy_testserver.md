# Copy to Testserver (Sync/Delete)

`classic-lotgd/copy_testserver.php` · **Category:** Testserver · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** None
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
Lets a player copy their live character into a test server's database (same MySQL host, different database), optionally with all prefs and inventory and with free boosts. Meant for Shinobi Legends' beta server; any player can use it, and it needs DB credentials stored in module settings.

## Resurrection compatibility
**Not planned for conversion.** It is a developer helper with no superuser check.

## What it does
- **Preferences page**: "Copy Char to Testserver" nav (for every player).
- The module page links to the test server URL and offers:
  - **Do it!** – inserts the account row into the test database if missing (`INSERT IGNORE`), then copies password hash, email-validation and forgotten-password fields, age, title, custom title, name, playername and dragon kills from live to test.
  - **Do it with all stats!** – additionally deletes the player's `module_userprefs` and `inventory` rows on the test DB and copies the live ones over.
- After copying, **all** accounts in the test database get their email fields set to `NONE,DEV` (privacy measure).
- If `givestuff` is on, each run adds 20000 bank gold, 200 DKs, 2000 donation points, 100 max HP, 200 charm and 200 gold to the test character.

## Settings
| Setting | Description | Default |
|---|---|---|
| testserver_url | URL of the test server (without `https://`) | URL |
| host | MySQL host | localhost |
| db | Test server database (destination) | Database |
| original_db | Live database (source) | Database_Source |
| user | MySQL user | User |
| pass | MySQL password | Password |
| givestuff | Hand out DKs etc. to boost | No |

## Player preferences
None.

## Hooks
- `footer-prefs` – copy nav.

## Database & files
Opens its own `mysqli` connection with the configured credentials; reads the source through the game's own DB connection (`original_db.table`) and writes to `db.table`.

## Notes
- **Security:** the original source had a commented-out MySQL root username and password. The password was removed from this repo's copy (it now reads `REMOVED`); treat the original credential as leaked.
- The DB password is stored in plain text as a module setting (visible to anyone with module-settings access).
- No superuser check: every player can trigger cross-database writes; with `givestuff` on, repeated runs keep stacking the bonuses on the test character.
- Table names are inconsistent: `accsync`/`sync` use unprefixed table names while the insert helper uses `db_prefix()`, so it breaks on installs with a table prefix.
- Defines global functions `givestuff()`, `sync()` and `accsync()` without a module prefix (name-clash risk). `givestuff()` calls `mysqli_error()` without the link argument, a fatal error on PHP 8 if a query fails.
