# Alignment in HOF

`classic-lotgd/hofalignment.php` · **Category:** Alignment · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** alignment 1.72
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
Adds two Hall of Fame lists: the most good and the most evil players by the `alignment` module's alignment value.

## Resurrection compatibility
**Not planned for conversion.** The converted `alignmenthof` already does the same.

## What it does
- Adds "Most Good Guys" and "Most Evil Guys" under an "Alignment" heading in the Hall of Fame.
- **Good** lists players whose alignment is at least the alignment module's `goodalign` setting, highest first; **Evil** lists those at or below `evilalign`, lowest first.
- Locked accounts and those hidden from leaderboards are excluded. Columns: rank, name, race (the alignment number itself is selected but not shown).

## Settings
None (uses `goodalign` and `evilalign` from `alignment`).

## Player preferences
None.

## Hooks
- `hof-add` (priority 75) – adds the two links.

## Database & files
Reads `accounts` and `module_userprefs` (alignment/alignment).

## Notes
- The list is not paged or limited; every qualifying player is shown on one page.
- The table helper is a copy of the core HOF display function with the paging globals unused.
- Pairs with `hofdemeanor`, which adds lawful/chaotic lists under the same heading.
