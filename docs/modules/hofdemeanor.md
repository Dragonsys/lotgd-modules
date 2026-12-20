# Demeanor in HOF

`classic-lotgd/hofdemeanor.php` · **Category:** Alignment · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** alignment 1.9
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
Adds two Hall of Fame lists, most lawful and most chaotic players, using the demeanor value of the Shinobi Legends version of the `alignment` module.

## Resurrection compatibility
**Not planned for conversion.** The converted `addahof` already does the same.

## What it does
- Adds "Most Lawful Guys" and "Most Chaotic Guys" under "Alignment" in the Hall of Fame.
- **Lawful** lists players whose `demeanor` pref is at least alignment's `lawfulalign` setting, highest first; **Chaotic** lists those at or below `chaosalign`, lowest first.
- Excludes locked and leaderboard-hidden accounts. Columns: rank, name, race.

## Settings
None (uses `lawfulalign` and `chaosalign` from `alignment`).

## Player preferences
None.

## Hooks
- `hof-add` (priority 75) – adds the two links.

## Database & files
Reads `accounts` and `module_userprefs` (alignment/demeanor).

## Notes
- Needs alignment 1.9 with demeanor support (Shinobi Legends). The repo's `alignment.php` is 1.82 and has no demeanor pref or `lawfulalign`/`chaosalign` settings, so this module will not install against it.
- No paging; a copy of `hofalignment` with different field names.
