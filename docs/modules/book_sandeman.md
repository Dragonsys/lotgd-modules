# Sandemans: A brief look at their race and culture (Book)

`classic-lotgd/book_sandeman.php` · **Category:** Library · **Version:** 1.0 · **Author:** Script by WebPixie. Coding by Silverfox. Sandeman race created by Ann Wilson
**Requires:** library (checked at install; not declared in `requires`)
**Source:** sandemanbook.zip from dragonprime-reborn.ca

## Summary
A Library lore book describing the Sandeman race (a genetically engineered warrior people by Ann Wilson), intended as background for a Sandeman race module. Flavour text only; no rewards.

## Resurrection compatibility
**Not planned for conversion.** I'm not converting the Sandeman lore book.

## What it does
- In the Library's **Shelves** page, adds "Sandemans: A brief look at their race and culture" under "Book Shelf" for every player (no library card check).
- Opening the book shows only the title and byline ("by Ann Wilson"); seven chapter navs show: Sandemans (overview), Warriors, Warriors'-Women, Clan Prefixes, Clans, War Dogs, and Unicorns.
- "Return Book to Shelf" goes back to the Library shelves (`op=shelves`).
- Install fails with a message if `library` is not installed.

## Settings
None.

## Player preferences
None.

## Hooks
- `library` – adds the book to the Library shelves.

## Database & files
None.

## Notes
- The text contains a few broken characters (shown as replacement characters in place of a pronoun, e.g. "have �'s cause of death"), apparently from a character-encoding mismatch in the original file.
- The page header says "A brief looks at" (typo).
