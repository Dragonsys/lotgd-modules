# Another Place In The Shades

`classic-lotgd/shadestalk.php` · **Category:** Shades · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** None
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
Adds a second chat room, "The Mourning Cemetery", for dead players in the Shades.

## Resurrection compatibility
**Not planned for conversion.** A second chat room that splits the audience.

## What it does
- **Shades**: "The Mourning Cemetery" nav under Places.
- The page shows a short description and a commentary area (section `shadestalk-mourning`, 30 lines, verb "mourns"), with a link back to the Shades.

## Settings
None.

## Player preferences
None.

## Hooks
- `shades` – adds the nav.

## Database & files
Uses the core `commentary` table (section `shadestalk-mourning`).

## Notes
- The page does not check that the player is dead; it is only reachable from the Shades nav.
