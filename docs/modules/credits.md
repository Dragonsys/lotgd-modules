# Credits

`classic-lotgd/credits.php` · **Category:** General · **Version:** 2005.10.25 · **Author:** Twisted.
**Requires:** None
**Source:** credits.zip from dragonprime-reborn.ca

## Summary
Adds a "Credits" link to every page footer that opens a popup listing the authors of the server's active modules, with a per-author view of their modules. Usable without logging in, and it has an unauthenticated SQL injection (see Notes).

## Resurrection compatibility
**Not planned for conversion.** The footer Credits link and the About page already cover it.

**Works on Resurrection v1.1.0, with one part lost.** Its footer "Credits" link is put in the {paypal} footer slot, which core always empties. Details: credits.php:44-50 pushes the link into `$args['paypal']` on everyfooter. Core: lib/pageparts.php:302-304 replaces {paypal} with '' on every page. The popup list itself works; the port should use another slot (the template has {source}, {credits}, {copyright}) or a nav link. (Core file paths are in the Resurrection v1.1.0 source.)

## What it does
- Every page footer gets a "Credits" link (in the PayPal area) to `runmodule.php?module=credits&op=list`, opened in a new window.
- **List** (`op=list`): a table of distinct authors of active modules (HTML tags and colour codes stripped) with the number of modules carrying that exact author string and a "View" link.
- **View** (`op=view&author=...`): for each module whose `moduleauthor` equals the author, shows its formal name and, if the module's `getmoduleinfo` contains a custom `credits` array (description, release, contributors), those details. It loads each module's file to call its `getmoduleinfo`.

## Settings
None.

## Player preferences
None.

## Hooks
- `everyfooter` – adds the Credits link to the footer `paypal` area.

## Database & files
Reads the core `modules` table. Helper files: `modules/credits/list.php` (author list), `modules/credits/view.php` (author detail), `modules/credits/notallowed.php` (colour-code stripper). `modules/credits/credits/credits/` contains duplicate copies of `list.php` and `notallowed.php` from the archive; they are not used.

## Notes
- **Security (serious):** the module sets `allowanonymous`, so `op=view` can be requested by anyone without logging in, with any `author` value. `view.php` puts `author` straight into `WHERE moduleauthor='$author'` (SQL injection, e.g. a UNION to read the accounts table) and echoes it unescaped into the page title and table (reflected XSS).
- The `allowforcednav` key in getmoduleinfo is not a core key and has no effect.
- `list.php` uses `mysql_real_escape_string()`, removed in PHP 7, so the list page fails on modern PHP.
- Author strings that differ only in colour codes or HTML are merged in the list, but the per-author count and View lookup use the stripped name, so such authors show 0 modules.
- The list counts only active modules; the view shows inactive ones too.
