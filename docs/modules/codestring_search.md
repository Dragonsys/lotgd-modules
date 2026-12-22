# Code String Search

`classic-lotgd/codestring_search.php` · **Category:** Administrative · **Version:** 0.0.6 · **Author:** MarcTheSlayer, based on Lonny Luberts' codesearch module
**Requires:** None
**Source:** Module Packs__modules_all.zip from dragonprime-reborn.ca

## Summary
An admin tool that searches the PHP files of the modules folder (and optionally the core) for a text string and shows syntax-highlighted source with the matches marked. Useful for developers, but it does not restrict the search page to superusers.

## Resurrection compatibility
**Not planned for conversion.** It is a developer source search, and any player could use it to read core files.

## What it does
- **Grotto**: "Code Search" under "LotGD Utils" (if `block` is on, it hides PQ LotGD Utils' duplicate code-search link).
- **Search form**: a case-insensitive string, an optional second string to narrow results, "only active modules", and "include core files". Results list matching files in four tables (core/module files containing both strings or only the first), with installed/active status for modules. Stats show directories and files read.
- Folders listed in `ignore` are skipped.
- **Source view** (needs the View Source superuser flag): opens the file in a popup with line numbers, colour or mono display, and matched lines highlighted (`match` colour).
- **List Active Modules**: names of active modules, linked to their source for View Source users.

## Settings
| Setting | Description | Default |
|---|---|---|
| ignore | Folders to ignore (colon separated) | datacache:phpmyadmin:images:stats:temp:templates:test |
| block | PQ LotGD Utils is installed (hide its link) | empty |
| comment | PHP comments colour | #FF8000 |
| default | PHP default colour | #0000BB |
| html | PHP HTML colour | #000000 |
| keyword | PHP keyword colour | #007700 |
| string | PHP string colour | #DD0000 |
| monotext | Mono text colour | #000000 |
| match | Matched code background colour | #00FF00 |

## Player preferences
None.

## Hooks
- `superuser`: grotto nav.

## Database & files
Reads `modules` for installed/active status; reads files from disk. No tables.

## Notes
- **Security:** the module sets `override_forced_nav` and the search page has no superuser check, so any logged-in player can open `runmodule.php?module=codestring_search` and search core files, including `dbconnect.php`. The match/no-match result is enough to guess secrets such as the database password piece by piece.
- **Security:** the source view builds the path from `op2` without checking for `..` or restricting to PHP files; with `core=1` it can display `dbconnect.php` (which core `source.php` refuses to show) or any readable file on the server. Limited to users with the View Source flag.
- Search strings are echoed back into the form and results unescaped (minor XSS for whoever submits them).
