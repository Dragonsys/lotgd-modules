# The Three Feathers

`classic-lotgd/book_threefeathers.php` · **Category:** Library · **Version:** 1.0 · **Author:** Lonny Luberts - based on Script by WebPixie.
**Requires:** library (any version; install fails without it)
**Source:** grimms_library_books.zip from dragonprime-reborn.ca

## Summary
One of the "Grimms Fairy Tales" add-on books for the Library module. It adds a book to the library shelves that prints the Brothers Grimm tale "The Three Feathers" and has a 1-in-3 chance to grant a little experience.

## Resurrection compatibility
**Not planned for conversion.** I'm not bringing this book to Resurrection Enhanced.

## What it does
- On the Library's Shelves page, players who own a library card see a "Grimms Fairy Tales" nav heading with a "The Three Feathers" link.
- Reading the book shows the full text of the tale. Each read rolls 1–3; on a 3 the player's experience is multiplied by 1.05 (+5%) with a "filled you with wisdom" message.
- "Return Book to Shelf" goes back to the library. There is no daily limit; the book can be re-read as often as the player likes.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| bookread | Has the player read this book? | false |

## Hooks
- `library`: adds the nav link on the Shelves page when the player's library `card` pref is 1.

## Database & files
None.

## Notes
- Part of a set of identical Grimm book modules from the same archive; only the title and story text differ.
- Unlimited re-reads mean unlimited 5% experience rolls (each roll needs only a click back through the library), which is an easy XP farm.
- The `bookread` pref is declared but never set or read.
- The link is shown only when the library `card` pref is 1; it ignores the Library's "card required" setting, so on a server where cards are not required, players without a card do not see the book.
- `$session[user][experience]` uses unquoted array keys, which is a fatal error (undefined constant) on PHP 8.
