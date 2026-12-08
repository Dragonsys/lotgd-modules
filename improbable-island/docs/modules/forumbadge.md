# Forum Badge

`improbable-island/modules/forumbadge.php` · **Category:** Administrative · **Version:** 2008-11-22 · **Author:** Dan Hall
**Requires:** None (needs the GD extension with FreeType)
**Source:** lotgd-archivist/Improbable-Island

## Summary
An image generator meant for forum signatures: `runmodule.php?module=forumbadge&acctid=N` draws a JPEG badge with a character's login, race, level and "Drive Kills". It is open to anonymous visitors and has an SQL injection, and its image files are missing, so it should not be enabled as is.

## What it does
- Loads `modules/buttonbase.png`, writes four lines of text with `modules/verdana.ttf` (login name, race, "Level N", "Drive Kills: N") and sends the result as a JPEG (quality 60).
- No hooks; the URL is meant to be embedded on other sites.

## Settings
None.

## Player preferences
None.

## Hooks
None.

## Database & files
Reads `accounts` (race, login, level, dragonkills). Needs `modules/buttonbase.png` and `modules/verdana.ttf`; neither is in this repo.

## Notes
- **Security:** with `allowanonymous` set, anyone can call it, and `acctid` from the URL goes unquoted into `WHERE acctid = $acctid`: an SQL injection open to the internet.
- The badge prints the account's **login** name (the name used to sign in) rather than the display name, which helps password guessing.
- It calls `page_header()`/`page_footer()` and `debug()` around the image, so HTML is appended to the JPEG output.
- `Imagejpeg($im, '', 60)` passes an empty filename; newer PHP versions expect `null` to stream the image.
- Otherwise not Island-specific apart from the "Drive Kills" label.
