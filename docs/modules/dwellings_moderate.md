# Dwellings Moderate

`classic-lotgd/dwellings_moderate.php` · **Category:** Administrative · **Version:** 0.0.2 · **Author:** MarcTheSlayer
**Requires:** dwellings 1.0
**Source:** Dwellings__dwellings_moderate_v0.0.2.zip from dragonprime-reborn.ca

## Summary
An admin helper that lists every dwelling's chat and coffers log in the commentary moderation screen, so moderators can jump straight to them.

## What it does
- Adds a "Dwelling Commentary" link to the moderation page.
- That page lists all dwellings grouped by type as "(id) name", each with a link to its main commentary (`dwellings-<id>`) and its coffers log (`coffers-<id>`) in `moderate.php`.
- While moderating a dwelling's area, it blocks the `dwellingseditor` "dwsu" nav for that dwelling.

## Settings
None.

## Player preferences
None.

## Hooks
- `header-moderate` – adds the nav link and blocks the editor link.

## Database & files
Reads the `dwellings` table.

## Notes
The run page has no superuser check of its own; it relies on only being linked from the moderation screen.
