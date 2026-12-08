# View My Bio

`improbable-island/modules/viewmybio.php` · **Category:** Bio · **Version:** 2009-11-10 · **Author:** Dan Hall
**Requires:** None
**Source:** lotgd-archivist/Improbable-Island

## Summary
Adds a "View my Bio" link under chat areas so players can check their own bio and come back. It uses Improbable Island's `commentaryoptions` hook and `buildcommentarylink()`, which stock 1.1.x does not have.

## What it does
- Below each commentary area, outputs a **View my Bio** link to `bio.php?char=<own id>` with a return link back to the current chat page.

## Settings
None.

## Player preferences
None.

## Hooks
- `commentaryoptions` – adds the link (Improbable Island commentary hook).

## Database & files
None.

## Notes
- Leaves a `debug($link)` call in place.
