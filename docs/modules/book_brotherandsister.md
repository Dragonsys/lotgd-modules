# Brother and Sister

`classic-lotgd/book_brotherandsister.php` · **Category:** Library · **Version:** 1.0 · **Author:** Lonny Luberts, based on script by WebPixie
**Requires:** library (checked at install, not declared)
**Source:** grimms_library_books.zip from dragonprime-reborn.ca

## Summary
A book for the Library module: the Grimm fairy tale "Brother and Sister", readable by players with a library card, with a chance of an experience bonus.

## Resurrection compatibility
**Not planned for conversion.** I'm leaving this book out of the conversion work.

## What it does
- **Library nav** ("Grimms Fairy Tales"): "Brother and Sister", shown if the player has a library card (`card` pref of the `library` module).
- Shows the full story text. Each time the page is opened there is a 1-in-3 chance of +5% experience.
- "Return Book to Shelf" goes back to the library.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| bookread | Has the player read this book (unused) | false |

## Hooks
- `library`: book nav.

## Database & files
None.

## Notes
- **Exploit:** there is no daily or one-time limit (`bookread` is never set), so a player can reopen the book repeatedly for unlimited 5% experience gains.
- Uses `$session[user][experience]` with bare constants, fatal on PHP 8.
