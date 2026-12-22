# Oneliners

`classic-lotgd/oneline.php` · **Category:** General · **Version:** 1.0 · **Author:** Lurch
**Requires:** None
**Source:** oneline.zip from dragonprime-reborn.ca

## Summary
Shows a random joke one-liner on the login (index) page. As shipped the module file contains a stray bare word that breaks it on PHP 8.

## Resurrection compatibility
**Not planned for conversion.** It is only a joke line on the login page, with no gameplay.

## What it does
- On every view of the index page it reads `oneline.txt` from the game's root folder, picks a random line and prints it as "Oneliner: ...".
- To add or change lines, edit `oneline.txt`, one line per entry.

Install: copy `modules/oneline/oneline.txt` to the game root (next to `index.php`). The readme is `modules/oneline/Readme.txt`.

## Settings
None.

## Player preferences
None.

## Hooks
- `index`: prints a random line from `oneline.txt`.

## Database & files
No tables. Reads `oneline.txt` (relative to the current directory, i.e. the game root). Bundled: `modules/oneline/oneline.txt` (about 25 sample jokes, some crude), `modules/oneline/Readme.txt`.

## Notes
- `getmoduleinfo` contains a stray `cccc` before the closing parenthesis. On PHP 7 this is an undefined-constant warning (it becomes an extra array value "cccc"); on PHP 8 it is a fatal "Undefined constant" error, so the module cannot even be listed or installed until the word is removed.
- If `oneline.txt` is missing, `file()` fails and `sizeof()` of `false` warns (fatal TypeError on PHP 8).
- The hook calls `define("ALLOWANONYMOUS", true)` every time, which does nothing useful at that point.
- The sample text file contains some sexual jokes; review it before use.
