# Show the Crimson Leaf Clover in HOF

`classic-lotgd/hofcrimsonleaf.php` · **Category:** Gypsy · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** crimsonleaf 1.0
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
Adds a Hall of Fame page listing the monthly winners recorded by the `crimsonleaf` (Crimson Leaf Clover) module.

## Resurrection compatibility
**Not planned for conversion.** Only matters with the Inventory system (`inventory`), which is not converted.

## What it does
- Adds "Show Crimson Leaf Clover Winners" under "Warrior Rankings" at the bottom of the Hall of Fame.
- The page shows a table of month and winner name, read from `crimsonleaf`'s `winners` setting; deleted accounts show as "Gone missing".

## Settings
None.

## Player preferences
None.

## Hooks
- `footer-hof` (priority 100) – adds the link.

## Database & files
Reads the `winners` setting of `crimsonleaf` and `accounts` (one query per winner).

## Notes
- Uses `each()` (removed in PHP 8).
- The dohook only returns `$args` inside the `footer-hof` case; for any other hook it would return null (only that hook is registered).
