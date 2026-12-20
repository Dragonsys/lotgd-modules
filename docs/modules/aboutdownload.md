# Download from this Site

`classic-lotgd/aboutdownload.php` · **Category:** About · **Version:** 1.0 · **Author:** CortalUX
**Requires:** None
**Source:** aboutdownload.zip from dragonprime-reborn.ca

## Summary
Adds a page to the About section that lists the server's active modules and lets anyone, logged in or not, download their PHP source. The block list does not work and the download handler accepts arbitrary paths, so this module is not safe to enable.

## Resurrection compatibility
**Not planned for conversion.** The converted modules are kept on GitHub, where each one has its download link and zip, so a page serving module source from the game is not needed. Its block list also does not work and its download handler accepts arbitrary paths.

## What it does
- Adds "Download from this Site" to the About page nav. On the module list page (`about.php?op=listmodules`) it adds a short note pointing to it.
- The module page repeats the About navs and shows a table of all active modules (name, version, author, download link). Modules whose category equals `catNope` are hidden.
- **Download link** (`op=download&file=<module>`): includes `modules/<file>.php`, calls its `_getmoduleinfo`, and if the category is not blocked, sends the module file as `<file>.php.txt`.
- The readme only says to copy the file into `modules/` and install it.

## Settings
| Setting | Description | Default |
|---|---|---|
| catNope | Category that cannot be downloaded | -NONE- |
| otherMods | Modules that cannot be downloaded, `*`-separated | example1*example2 |

## Player preferences
None.

## Hooks
- `header-about`: adds the nav and the note on the module list page.

## Database & files
Reads the core `modules` table. Readme at `modules/aboutdownload/aboutdownload/readme.txt`.

## Notes
- **Security:** the module sets `allowanonymous`, so logged-out visitors skip the forced-nav check and control `file`. `file_exists("modules/".$file.".php")` followed by `require_once` lets `../`-style paths include and run any `.php` file on the server. The source is only sent when the included file defines a matching `_getmoduleinfo` function. Inactive modules can be downloaded too.
- **The `otherMods` block list never works.** The download handler splits it on `|`, the list on `*`, and both test `isset($nallowed[$file])`, which checks array keys (0, 1, …), not module names.
- Publishing module source can expose site-specific code. Only `catNope` actually hides anything.
- `aboutdownload_dohook` does not `return $args`.
- The list page `require_once`s every active module file just to read its info.
