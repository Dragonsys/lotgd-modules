# Find Fools Gold

`classic-lotgd/findfoolgold.php` · **Category:** Holidays|Forest Specials · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** None
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
An April Fools' joke event: on 1 April players "find" a huge random amount of gold and gems, then learn it was a prank. Nothing is actually awarded.

## Resurrection compatibility
**Not planned for conversion.** Only flavour or a joke, with no gameplay.

## What it does
- Only on 1 April (server date): forest event weight 100, village event weight 20; 0 on all other days.
- The player is told they found 10,000 to INT_MAX gold and 100 to INT_MAX/1000 gems.
- Clicking "Continue" shows a large "Lirpa Loof! ;)" ("April Fool" backwards). Gold and gems are never changed.

## Settings
None.

## Player preferences
None.

## Hooks
- Event hook `forest`: chance 100 on 1 April, else 0.
- Event hook `village`: chance 20 on 1 April, else 0.

## Database & files
None.

## Notes
- Prints a `debug()` line with the date on each run.
