# The Scriptor

`classic-lotgd/scriptor.php` · **Category:** Administrative · **Version:** 1.1 · **Author:** Christian Rutsch
**Requires:** None
**Source:** scriptor.zip from dragonprime-reborn.ca

## Summary
An admin statistics page in the grotto showing counts of players by mount, sex, marriage, specialty, race, location, alive/dead, level, and totals of gold and gems.

## Resurrection compatibility
**Not planned for conversion.** I'm leaving this one unconverted. It is a statistics page for admins, and its file starts with a short open tag that stops it loading when `short_open_tag` is off.

## What it does
- Users with Edit Users rights get "The Scriptor" in the grotto.
- The page lists: mount owners per mount; men and women; married men/women and how many are married to the NPC barmaid/bard; players per specialty; per race; per location; living vs. dead; total and average gold in hand, gold in bank and gems; players per level.

## Settings
None.

## Player preferences
None.

## Hooks
- `superuser`: grotto link.

## Database & files
Read-only queries on `accounts` and `mounts`.

## Notes
- The file starts with a short open tag `<?`; with `short_open_tag` off it will not load.
- Players without a mount are not counted (the join drops `hashorse` = 0).
- Race names are printed raw; the `racenames` lookup is built but not used.
- The run page does not check superuser rights again; it depends on the game letting players follow only the links it offered.
