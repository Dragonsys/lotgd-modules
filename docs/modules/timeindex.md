# Date Display on Index

`classic-lotgd/timeindex.php` · **Category:** General · **Version:** 0.11 · **Author:** Chris Vorndran
**Requires:** None
**Source:** timeindex.zip from dragonprime-reborn.ca

## Summary
Shows the current real-world date ("Today is: Monday the 1st of January, 2007") on the login page.

## Resurrection compatibility
**Not planned for conversion.** A single line of text on the login page.

## What it does
- Prints the server date in large text on the index (home) page, either above the login form or below the template selector (centered), in a selectable colour.

## Settings
| Setting | Description | Default |
|---|---|---|
| hook | Where it displays: 1 Above Login, 2 Below Template Selector | 1 |
| color | Colour code of the text | 3 (Dark Cyan) |

## Player preferences
None.

## Hooks
- `index` – output above the login form (setting 1).
- `footer-home` – output below the template selector (setting 2).

## Database & files
None.

## Notes
- In the colour list "Bright Cyan" uses code `3`, the same as Dark Cyan (should be `#`).
- The date uses the server's PHP time zone.
