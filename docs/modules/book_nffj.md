# No Food for Jenny (Book)

`classic-lotgd/book_nffj.php` · **Category:** Library · **Version:** 1.0 · **Author:** Story written by Jessica Riviere; converted to LotGD Library Book by Alex Riviere (aka Fimion); Webpixie Template
**Requires:** library (checked at install; not declared in `requires`)
**Source:** book_nffj.zip from dragonprime-reborn.ca

## Summary
A short children's picture-book style story about Jenny the dog, added to the Library under a "Children's Section" heading. Flavour text only; no rewards.

## Resurrection compatibility
**Not planned for conversion.** I'm leaving Jenny's story in the archive.

## What it does
- In the Library's **Shelves** page, adds "No Food for Jenny" under "Children's Section" for every player (no library card check).
- The book has a title page plus 14 pages, with "Next"/"Previous" navs and a "Table of Contents" listing every page.
- "Return Book to Shelf" goes to `runmodule.php?module=library` with no `op`.
- No stat changes. Install silently fails (no message) if `library` is not installed.

## Settings
None.

## Player preferences
None.

## Hooks
- `library` – adds the book under "Children's Section".

## Database & files
None.

## Notes
- The run function sets `$session['user']['specialinc'] = "module:book_nffj"` and then clears it again in every page branch; leftover template code with no effect for the offered pages.
- Commented-out HTML page links remain throughout.
- "Return Book to Shelf" with an empty `op` lands on a blank Library page with only the village nav (should be `op=shelves`).
