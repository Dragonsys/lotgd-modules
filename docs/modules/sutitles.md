# Musik

`classic-lotgd/sutitles.php` · **Category:** General · **Version:** 1.0 · **Author:** Vancha March
**Requires:** None
**Source:** lotgd-archivist/1.x_modules (anpera)

## Summary
Meant to play a background music file on the login (index) page. Despite the file name `sutitles`, it is a renamed copy of a "music.php" module from logd-diablo.at. As shipped the file has a syntax error and cannot be loaded.

## Resurrection compatibility
**Not planned for conversion.** It has a PHP parse error.

## What it does
- On the index page (no `op`), it would output a hidden `<embed>` tag pointing at the `url` setting, looping if `loop` is on.

## Settings
| Setting | Description | Default |
|---|---|---|
| url | URL of the music file (German: "URL zum Musicfile") | http:// |
| loop | Repeat the music? | 1 |

## Player preferences
None.

## Hooks
- `index` – adds the embed tag to the login page.

## Database & files
None. Plays an external file at the admin-set URL.

## Notes
- Broken: the `switch($hookname)` block in `sutitles_dohook()` is never closed (9 opening braces, 8 closing), so PHP reports a parse error and the module cannot be installed or loaded.
- The URL is written into the tag unquoted and unescaped (admin-set only).
- `<embed>` with `hidden=true` is obsolete; modern browsers block autoplaying audio.
- The settings labels and name are German; the header comment names the file `music.php`.
