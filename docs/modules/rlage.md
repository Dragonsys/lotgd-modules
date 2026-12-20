# Real Life Age

`classic-lotgd/rlage.php` · **Category:** Account · **Version:** 0.0.1 · **Author:** Stephen Kise
**Requires:** None
**Source:** lotgd-archivist/lotbd-modules (src)

## Summary
An unfinished stub from Legend of the Blue Dragon meant to record a player's date of birth and whether they are an adult. Only the module info and install function exist; it does nothing and should not be enabled.

## Resurrection compatibility
**Not planned for conversion.** Unfinished stub that does nothing.

## What it does
Nothing yet. The install function registers three hooks whose intended purpose is given in comments:
- `create-form` – add date-of-birth fields to the character creation form.
- `process-create` – set `is_adult` from the date of birth.
- `newday` – re-check adulthood when a birthday passes.

There is no `rlage_dohook`, `rlage_uninstall` or `rlage_run` function.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| month | Month | (empty) |
| day | Day | (empty) |
| year | Year | (empty) |
| is_adult | Is this player an adult? | 0 |

## Hooks
- `create-form`, `process-create`, `newday` – registered, but no handler exists.

## Database & files
None.

## Notes
- Because the dohook function is missing, the registered hooks will raise errors when they fire (including on every new day), and uninstalling has no uninstall function to call.
- The pref definitions use a ", text|" style with a space after the comma; the stock 1.1.x form parser may not read these types correctly.
