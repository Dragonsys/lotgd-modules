# Courting Ione - A Love Ballad

`classic-lotgd/book_ione.php` · **Category:** Library · **Version:** 1.1 · **Author:** Script by WebPixie, Author Enderandrew
**Requires:** library (checked at install; not declared in `requires`)
**Source:** library-books.zip from dragonprime-reborn.ca

## Summary
A Library add-on book: a seven-page ballad by Enderandrew (T. J. Brumfield) about a fisherman, O'Connor/Erik, courting a dancer named Ione. Reading the last page has a 1-in-3 chance to raise charm by 1.

## Resurrection compatibility
**Not planned for conversion.** I won't be bringing the Ione ballad across.

## What it does
- In the Library's **Shelves** page, adds "Courting Ione - A Love Ballad" under the "Book Shelf" nav heading, only for players whose `library` pref `card` is 1.
- Opening the book (no `op`) shows only the title and byline; the "Chapters" navs "Page 1" to "Page 7" show the pages.
- Page 7 rolls `e_rand(1,3)`; on a 3 it raises charm by 1 and shows "The book has inspired both your wit and heart! You gain some Charm!".
- Page 1 decrements a `readleft` pref of the `library` module (see Notes).
- "Return Book to Shelf" goes to `runmodule.php?module=library` with no `op`.
- Install fails with a message if `library` is not installed. The readme (`modules/book_ione/readme.txt`, shared by book_ione and book_quotes) only says to copy both files and activate them.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| bookread | Has the player read this book? | false |

## Hooks
- `library` – adds the book link to the Library shelves for card holders.

## Database & files
None. Readme at `modules/book_ione/readme.txt`.

## Notes
- **Hidden unless library cards are on.** The Library only sets `card` = 1 when a card is bought, and only sells cards when its `ca` setting is on (default off), so with default Library settings the book never appears.
- **Unlimited reward.** Page 7 links to itself, so a player can click "Page 7" repeatedly for the 1-in-3 reward with no limit.
- `readleft` is not defined or used by the Library module in this repo; the decrement is leftover code that just writes an undeclared, ever-falling pref. `bookread` is declared but never used.
- "Return Book to Shelf" with an empty `op` lands on a blank Library page with only the village nav (should be `op=shelves`).
- PHP compatibility: `$session[user][charm]+=1` uses unquoted array keys; fatal error on PHP 8 when the reward triggers.
