# Fairies (Book)

`classic-lotgd/book_fairies.php` · **Category:** Library · **Version:** 1.0 · **Author:** Script by WebPixie. Author: Aelia
**Requires:** cryingfairy (Crying Fairy by Aelia), library (Library by Chris Vorndran)
**Source:** cryingfairy.zip from dragonprime-reborn.ca

## Summary
A lore book for the Crying Fairy quest: a four-chapter guide "All About Fairies" in the Library, visible only to players who have accepted the Crying Fairy's quest. Pure flavour text; no rewards.

## Resurrection compatibility
**Not planned for conversion.** I'm leaving the fairy lore book unconverted.

## What it does
- In the Library's **Shelves** page, adds "All About Fairies" under "Book Shelf" when the player's `cryingfairy` pref `agreed` is greater than 0 (any "Yes" stage of that quest; declined or not asked hides it).
- Chapters (navs under "Chapters"): Introduction (the five fairy races and their wing types), Magic, Development (wisps and growth), Alignment (good and dark fairies).
- "Return Book to Shelf" goes back to the Library shelves (`op=shelves`).
- No stat changes.

## Settings
None.

## Player preferences
None.

## Hooks
- `library` – adds the book to the shelves for players on the Crying Fairy quest.

## Database & files
None.

## Notes
- Does not check for a library card, unlike the Grimm and Enderandrew books.
- The initial shelf link already uses `op=start`, so the book opens on the Introduction.
