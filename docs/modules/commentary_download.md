# Mail Downloader 1.1.1nb

`classic-lotgd/commentary_download.php` · **Category:** Commentary · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** None (needs the FPDF library, see below)
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
Adds a "Grab commentlines as PDF" form under commentary areas so players can download the last 100–1000 lines of a chat area as a PDF. Despite the name, it exports commentary, not mail. It has a serious SQL injection and lets any player read any commentary section.

## Resurrection compatibility
**Not planned for conversion.** It has an SQL injection and needs FPDF, which is not shipped.

## What it does
- Under the first commentary box on a page, shows a line-count dropdown (100 to 1000 in steps of 100) and a submit button.
- Submitting posts `section` and `lines` to `runmodule.php?module=commentary_download&op=grab`, which selects that many recent comments from the section, converts colour codes, emotes (`:`, `::`, `/me`, `/game`) to plain text and streams `ShinobiCommentary.pdf`. The header text links to shinobilegends.com.

## Settings
None (only a title row).

## Player preferences
None.

## Hooks
- `insertcomment` – adds the download form below the comment box.

## Database & files
- Reads `commentary` joined with `accounts`.
- Needs FPDF at `fpdf/fpdf.php` relative to the game root; it is not in the archive or this repo. The font path is hard-coded to `/var/www/html/naruto/fpdf/font/`.

## Notes
- **Security – SQL injection:** `section` and `lines` come from POST and go into the query unescaped (`WHERE section='$section' … LIMIT $lines`). Any logged-in player can inject SQL.
- **Security – data exposure:** the section is a hidden form field, so a player can change it and download any commentary section, including clan, staff or private rooms they cannot normally see. The module also sets `override_forced_nav`.
- `fpdf/fpdf.php` is `require_once`d inside the hook, so with the module active and FPDF missing, every page with a comment box fails with a fatal error.
- `define('FPDF_FONTPATH', …)` runs on every hook call; repeated calls trigger "already defined" warnings.
- `$opt` is used before it is initialised (notice).
