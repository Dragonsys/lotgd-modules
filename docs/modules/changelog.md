# Changelog

`classic-lotgd/changelog.php` · **Category:** Administrative · **Version:** 0.1.0 · **Author:** Stephen Kise
**Requires:** None
**Source:** lotgd-archivist/lotbd-modules (src)

## Summary
A public "Server Changelog" page built from the core game log: module installs (and, on LotBD, translation saves and git updates from the `git` module) are logged under a changelog category and listed 25 per page. Written for Legend of the Blue Dragon; most of it works on 1.1.x, which has the `gamelog` table.

## Resurrection compatibility
**Not planned for conversion.** The game log and the staff home page already show recent changes.

## What it does
- **Logging:** when an admin installs a module (single or mass install) in the Module Manager, writes "installed the X module" to the game log in the changelog category. On a `translation-save` hook (LotBD only) it logs "translated text in the X section" under the default `general` category.
- **Viewing:** "View Changelog" nav in the village Info section (if `infonav`) and on the About page. The page lists changelog entries newest first, 25 per page, using the `format` setting with the author's name (or `default_user` for system entries) and the message. Logged-out visitors can view it.
- **Every new day** (runonce) it sets the date of *all* changelog entries to the current time.

## Settings
| Setting | Description | Default |
|---|---|---|
| infonav | Display the changelog link in the village | Yes |
| category | Game log category to list changes under | Changelog |
| default_user | Name used when the entry has no account | Sytstem |
| format | Format for each line (needs two `%s`: name, message) | `` `%%s `@%s`0`n`n `` |

## Player preferences
None.

## Hooks
- `header-modules`: logs module installs.
- `village`: "View Changelog" in the Info section.
- `header-about`, `about` (priority 2): "View Changelog" under About LoGD.
- `newday-runonce`: resets all changelog entry dates to now.
- `translation-save`: logs translation edits (this hook is not called by stock 1.1.x).

## Database & files
Reads and updates the core `gamelog` table; joins `accounts` for names.

## Notes
- Required by the `git` module, which writes git commit messages into the same category.
- The newday update wipes the real timestamps of every entry, which defeats ordering by date (the list is ordered by `logid`, so the order survives).
- Mass actions other than install are logged as "massed the ... modules"; `$plural` is undefined for single installs (notice).
- `allowanonymous` is set: for logged-out visitors `ret` and `offset` are unchecked. `ret` only builds a "Go back" link (`<ret>.php`); a negative `offset` gives a SQL error.
- Default `default_user` is misspelt "Sytstem".
