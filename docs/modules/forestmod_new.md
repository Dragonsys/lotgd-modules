# Forst Modification inspired by XChrisX for 1.1.1 DP Version

`classic-lotgd/forestmod_new.php` · **Category:** Forest · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** None (DragonPrime 1.1.1 or later)
**Source:** forestmod_new.zip from dragonprime-reborn.ca

## Summary
1.1.1+ version of forestmod: adds a "Complete Healing" link in the forest and "till the end" search links that use core forest.php's own `auto=full` support. Do not run it together with `forestmod`.

## Resurrection compatibility
**Works on Resurrection v1.1.0, with one part lost.** One-click "search and fight till the end" links no longer work; core only auto-fights after the search. Details: Links forest.php?op=search&auto=full (forestmod_new.php:46-48). Core: a GET search only shows the search form (lib/forest_combat.php:127-131), and `rounds` is refused on a search POST, allowed only on op=fight (lib/forest_combat.php:144-148). Core itself offers "Until current enemy dies" when `autofightfull`=1. The "Complete Healing" link works. (Core file paths are in the Resurrection v1.1.0 source.)

## What it does
- Adds an "Actions" section to the forest navs:
  - **Complete Healing (X gold)**: shown when hurt and able to pay. Cost: log(level) x (missing HP + 10), multiplied by (`healmultiply` result + 0.05), i.e. about 5% more than the healer. Heals to max HP plus any Tynan bonus HP (`tynan` pref `hitpoints`), deducts gold and returns to the forest.
  - **Slumber / Seek out / Thrillseeking (till the end)**: links to `forest.php?op=search&auto=full` with the matching `type`, so the core forest search runs and the fight is resolved in one go. Slumber is hidden at level 1. A "Suicide (till the end)" link is present but commented out.

## Settings
None.

## Player preferences
None.

## Hooks
- `forest`: adds the Actions navs.

## Database & files
None.

## Notes
- The healing step does not re-check gold; it relies on the nav only being shown when the player can pay.
