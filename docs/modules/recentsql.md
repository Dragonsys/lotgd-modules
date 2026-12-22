# Recent SQL/PHP history

`classic-lotgd/recentsql.php` · **Category:** Administrative · **Version:** 1.0 · **Author:** Eric Stevens
**Requires:** None (extends the core Raw SQL/PHP page)

## Summary
An admin convenience for the core Raw SQL / Raw PHP page: remembers each admin's recently run statements and lets them save named favourites.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. It adds history and favourites to the Raw SQL page, which Resurrection removed. `rawsql.php` is gone (404, see `docs/CHANGES-FROM-1.1.2.md:18`), the hooks `rawsql-execsql`, `rawsql-execphp`, `rawsql-modsql` and `rawsql-modphp` never fire (`docs/MODULE-AUTHOR-GUIDE.md:598-599`), and there is no `rawsql.php` in the core root. These paths are in the Resurrection v1.1.0 source.

## What it does
On `rawsql.php` (available only to admins with raw SQL access):
- Every executed SQL or PHP statement is added to that admin's recent list (max `max_history`, default 10; duplicates removed).
- A "Recent sql/php" dropdown with a Load button puts a past statement back into the editor.
- A small form adds the most recently executed statement as a named favourite, or removes a favourite by name.
- "SQL Favorites" and "PHP Favorites" nav sections list saved favourites; clicking one loads it into the editor.

## Settings
| Setting | Description | Default |
|---|---|---|
| max_history | Max number of items to keep in recent history | 10 |

## Player preferences
All view-only, per admin:

| Preference | Description | Default |
|---|---|---|
| recentSQL | Recent SQL | (blank) |
| recentPHP | Recent PHP | (blank) |
| favoriteSQL | Favorite SQL | (blank) |
| favirotePHP | Favorite PHP (misspelt; see Notes) | (blank) |

## Hooks
- `rawsql-execsql`, `rawsql-execphp` — record executed statements.
- `footer-rawsql` — recent list, favourites form and favourite navs.
- `rawsql-modsql`, `rawsql-modphp` — load a recent or favourite statement into the editor.

## Database & files
None.

## Notes
- The declared pref `favirotePHP` is a typo; the code stores PHP favourites in `favoritePHP`, so the declared one is never used.
- `array_unique` keeps the *first* copy of a duplicate, so re-running an old statement does not move it to the top (the code comment says the opposite) and it can be dropped as oldest.
- Uses `each()`, removed in PHP 8.
- Stored statements are kept as view-only module prefs on the admin's account, so they show in the user editor.
