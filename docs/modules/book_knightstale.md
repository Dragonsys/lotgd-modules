# The Knights Tale

`classic-lotgd/book_knightstale.php` · **Category:** Library · **Version:** 1.0 · **Author:** Lonny Luberts - based on Script by WebPixie.
**Requires:** library (checked at install; not declared in `requires`)
**Source:** grimms_library_books.zip from dragonprime-reborn.ca

## Summary
A Library add-on that puts Chaucer's "The Knight's Tale" (a modern verse rendering, about 2,250 lines) on the Library shelves. Reading it has a 1-in-3 chance to raise the reader's experience by 5%. Shipped with the Grimm book set and built from the same template.

## Resurrection compatibility
**Not planned for conversion.** I'm not converting The Knights Tale.

## What it does
- In the Library's **Shelves** page, adds "The Knights Tale" under the "Grimms Fairy Tales" nav heading, only for players whose `library` pref `card` is 1.
- Opening the book shows the whole poem on one page, credited "Written by Geoffrey Chaucer".
- Each opening rolls `e_rand(1,3)`; on a 3 experience is multiplied by 1.05. No daily or per-book limit.
- The only nav is "Return Book to Shelf" (`runmodule.php?module=library`, no `op`).
- Install fails with a message if `library` is not installed.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| bookread | Has the player read this book? | false |

## Hooks
- `library` – adds the book link to the Library shelves for card holders.

## Database & files
None. The text is embedded in the PHP file (one `output()` call).

## Notes
- **Hidden unless library cards are on.** The Library only sets `card` = 1 when a card is bought, and only sells cards when its `ca` setting is on (default off), so with default Library settings the book never appears.
- **Repeatable XP gain**: nothing stops re-reading for a compounding 5% experience gain on one read in three.
- Shelved under "Grimms Fairy Tales" although it is Chaucer.
- The poem uses raw line breaks inside the string rather than `` `n `` codes, so the verse layout may not survive output.
- `bookread` pref is never used. "Return Book to Shelf" goes to the Library with an empty `op`, which shows a blank Library page with only the village nav (should be `op=shelves`).
- PHP compatibility: `$session[user][experience]` uses unquoted keys; fatal error on PHP 8 when the reward triggers.
