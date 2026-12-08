# topoutput

`improbable-island/modules/topoutput.php` · **Category:** Improbable · **Version:** 2010-02-24 · **Author:** Dan Hall
**Requires:** None
**Source:** lotgd-archivist/Improbable-Island

## Summary
A developer experiment that does nothing useful: it prints the text `!!!TOP!!!` at the top of every logged-in page. Do not enable it.

## What it does
- On every logged-in page header, outputs `!!!TOP!!!`.
- On every logged-in page footer, tries to replace that text with "Woo yay!", but the `str_replace()` result is discarded and `$output` is not the global there, so nothing changes.
- When the file is loaded it also calls `debug($output)`.

## Settings
None.

## Player preferences
None.

## Hooks
- `everyheader-loggedin` – prints the marker.
- `everyfooter-loggedin` – no effect.

These hook names come from Improbable Island's core.

## Database & files
None.

## Notes
- Dead test code.
