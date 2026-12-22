# Useless Pref Removal

`classic-lotgd/pref_remove.php` · **Category:** Administrative · **Version:** 1.0 · **Author:** Chris Vorndran
**Requires:** None
**Source:** pref_remove.zip from dragonprime-reborn.ca

## Summary
A one-click cleanup tool that deletes `module_userprefs` rows whose module name is a number, which some buggy modules create.

## Resurrection compatibility
**Not planned for conversion.** It is a one-off repair tool.

## What it does
- Grotto (megausers only): **Actions > Useless Pref Removal**.
- The page counts rows in `module_userprefs` whose `modulename` is numeric and offers **Remove Prefs**, which deletes them and reports how many were removed.

## Settings
None.

## Player preferences
None.

## Hooks
- `superuser`: nav link for users with `SU_MEGAUSER`.

## Database & files
Reads and deletes from `module_userprefs`.

## Notes
- Both pages load every row of `module_userprefs` into PHP and test them one at a time; on a large table this is slow. The delete is issued once per matching row (repeating the same `DELETE` for each row of the same module name), so the "rows deleted" count is accurate but the work is redundant.
- The run page itself has no superuser check; it is only reachable through the megauser grotto link.
