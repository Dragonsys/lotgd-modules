# How Do You...

`classic-lotgd/book_howdoyou.php` · **Category:** Library · **Version:** 1.0 · **Author:** Lonny Luberts - based on Script by WebPixie.
**Requires:** library (checked at install; not declared in `requires`)
**Source:** grimms_library_books.zip from dragonprime-reborn.ca

## Summary
A Library add-on that puts a short untitled love poem ("How do you explain? How do you describe?...", credited to "Unknown") on the Library shelves under the "Grimms Fairy Tales" heading. Reading it has a 1-in-3 chance to raise the reader's experience by 5%.

## Resurrection compatibility
**Not planned for conversion.** I decided not to convert this one.

## What it does
- In the Library's **Shelves** page, adds a "How Do You..." link under a "Grimms Fairy Tales" nav heading, but only if the player's `card` pref in the `library` module is 1 (they own a library card).
- Opening the book shows the poem, a single nine-line verse credited "Written by Unknown".
- Each time the book is opened, `e_rand(1,3)` is rolled; on a 3 the player's experience is multiplied by 1.05 and they see "The book has filled you with wisdom beyond your years!". There is no daily or per-book limit.
- The only nav is "Return Book to Shelf", which goes to `runmodule.php?module=library` with no `op`.
- Install fails with a message if the `library` module is not installed.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| bookread | Has the player read this book? | false |

## Hooks
- `library` – adds the book link to the Library shelves for card holders.

## Database & files
None.

## Notes
- **Hidden unless library cards are on.** The link requires `library` pref `card` = 1, which the Library only sets when a player buys a card, and the Library only offers cards when its `ca` ("Are Library Cards needed") setting is on (default off). With default Library settings the book never appears.
- **Repeatable XP gain.** Nothing limits re-reading, so a player can loop Library → Shelves → book for a compounding 5% experience gain on one in three reads, at no turn cost.
- The `bookread` pref is declared but never read or written.
- "Return Book to Shelf" goes to the Library with an empty `op`, which the Library does not handle; the player gets a blank Library page with only the Leave/village nav. Linking to `op=shelves` would be correct.
- PHP compatibility: `$session[user][experience]` uses unquoted array keys (undefined constants). This is a warning on PHP 7 and a fatal error on PHP 8, so the reward roll crashes the page on PHP 8 when it hits.
- Despite being shelved under "Grimms Fairy Tales", this is not a Grimm story; the byline is "Unknown".
