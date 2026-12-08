# Bug Tracker

`improbable-island/modules/bugtracker.php` · **Category:** Administrative · **Version:** 2009-12-17 · **Author:** Dan Hall
**Requires:** None
**Source:** lotgd-archivist/Improbable-Island

## Summary
The start of a public bug tracker meant to replace petitions. Only the table creation exists; the page itself is fully commented out. Do not enable.

## What it does
- On install, tries to create a `bugs` table.
- `bugtracker_run()` is entirely commented out (the draft would list public bugs, each with its own commentary section, and a submit form). Visiting the module produces an empty response.
- No hooks are registered, so there is no link to it.

## Settings
None.

## Player preferences
None.

## Hooks
None.

## Database & files
- Table `bugs` (columns `status`, `public`, `info`, and an id column).

## Notes
- The table definition is broken: the key `id` is defined with the column name `creatureid`, while the primary key refers to `id`, so `synctable` will fail or create an unusable table.
- Sets `override_forced_nav`, but since the run function does nothing this has no effect now. If the commented code is revived, note that its draft uses `$db_query(...)` (a variable, not the function) and a `case default:` that is invalid PHP.
