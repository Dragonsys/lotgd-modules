# Information Center

`classic-lotgd/infocenter.php` · **Category:** General · **Version:** 1.0 · **Author:** Rolland
**Requires:** None
**Source:** Information Center.zip from dragonprime-reborn.ca

## Summary
A small popup help/info system: an "Information Center" link in every page footer opens a contents page with up to ten admin-written text pages, optional FAQ/petition links and up to five extra external links.

## Resurrection compatibility
**Not planned for conversion.** A popup of a few admin-written info pages; the game's FAQ and petitions cover this.

## What it does
- Adds an "Information Center" link to the footer `source` area of every page; it opens a 500×300 popup. Works for logged-out visitors too.
- **Contents page:** `ctext`, then links to each enabled page (`show1`–`show10`), the FAQ and petition pages if enabled, and up to five custom links (optionally opening in a new window).
- **Pages 1–10:** title `nameN` and body `textN`, with a link back to the contents.
- Admin text is output with HTML allowed, so pages can contain markup.

## Settings
| Setting | Description | Default |
|---|---|---|
| ctext | Text on the contents page | empty |
| faq | Show link to the FAQ | 0 |
| petition | Show link to petitions | 0 |
| show1 ... show10 | Show page N in the contents | 0 |
| name1 ... name10 | Name of page N | empty |
| text1 ... text10 | Text of page N | empty |
| link1 ... link5 | Show extra link N | 0 |
| nlink1 ... nlink5 | Name of extra link N | empty |
| url1 ... url5 | URL of extra link N | empty |
| open1 ... open5 | Open extra link N in a new window | 0 |

## Player preferences
None.

## Hooks
- `everyfooter` – adds the popup link.

## Database & files
None.

## Notes
- Sets `allowanonymous` and `override_forced_nav`; the pages only show admin text, so this is fine.
- Extra links 3 and 4 use `url1` instead of their own URL when "open in new window" is on.
- The footer link HTML has a stray quote before `class='motd'`.
