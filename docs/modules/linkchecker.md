# Linkchecker for your installed modules

`classic-lotgd/linkchecker.php` · **Category:** Administrative · **Version:** 1.01 · **Author:** Oliver Brendel
**Requires:** None
**Source:** linkchecker.zip from dragonprime-reborn.ca

## Summary
An admin tool that checks whether the "download" URL of every installed module still works, and lists the results in a table.

## Resurrection compatibility
**Not planned for conversion.** The game's fixed compatible module list already covers it.

## What it does
- Adds "Check Moduledownloadlinks" to the module manager for users with `SU_MANAGE_MODULES`.
- After a warning that it can take minutes, "Execute" goes through all rows of the `modules` table. For each `http...` download link (except ones that end in "download" or start with "modules/") it tries to open the URL with `fopen()` and reports "Ok" or "Not ok!". Other links are labelled Core Module, Not publicly released (empty), Autodownloading (`modules/...?op=download`) or No Http Link.
- Settings choose which columns are shown (formal name, author, filename, download URL) and how many characters to cut them to.

## Settings
| Setting | Description | Default |
|---|---|---|
| showformal | Show formal name column | false |
| shortenformal | Shorten formal name to N chars (0 = no) | 25 |
| showauthor | Show module author column | false |
| shortenauthor | Shorten author to N chars | 25 |
| showfilename | Show filename column | true |
| shortenfilename | Shorten filename to N chars | 25 |
| showdownload | Show download path column | true |
| shortendownload | Shorten download path to N chars | 0 |

## Player preferences
None.

## Hooks
- `footer-modules` – the nav in the module manager.

## Database & files
Reads `modules`. Makes outbound HTTP requests to every module download URL (needs `allow_url_fopen`).

## Notes
- Most dragonprime.net download links in old modules are dead, so expect many "Not ok!" results.
- Each URL is fetched in sequence with no timeout handling, so the page can hit PHP's execution time limit. `error_reporting(0)` is used during the loop.
- Download URLs and filenames are printed raw (`rawoutput`) without escaping.
- `$download=auto` uses a bare constant (fatal on PHP 8).
- Boolean defaults are written as "false"/"true" strings rather than 0/1.
