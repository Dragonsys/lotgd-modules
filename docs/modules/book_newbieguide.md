# Farmies' Guide To The Lands (Book)

`classic-lotgd/book_newbieguide.php` · **Category:** Library · **Version:** 1.0 · **Author:** Script by WebPixie. Author Sichae
**Requires:** library (checked at install)
**Source:** lotgd-archivist/1.x_modules (misc_wayback)

## Summary
A short beginner's guide "book" for the Library module with six gameplay tips.

## Resurrection compatibility
**Not planned for conversion.** I'm not converting the beginner's guide.

## What it does
- Adds **Farmies' Guide To The Lands** under "Book Shelf" in the library.
- Shows six tips by Sichae Saracen: bank your money for better gear, take PvP you can win, heal often, resurrect when possible, the inn and healing get expensive after about level 8, and invest in mounts.

## Settings
None.

## Player preferences
None.

## Hooks
- `library` – adds the book nav.

## Database & files
None.

## Notes
- Part of Sichae's "librarypack"; the repo's `modules/library.php` is a different file but still fires the `library` hook and has `op=shelves`.
- Tip 1 says blowing your money is "HIGHLY recommended" while meaning the opposite.
- Without `op=read` the page has no navigation.
