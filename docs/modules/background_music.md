# Background Music

`classic-lotgd/background_music.php` · **Category:** General · **Version:** 1.0 · **Author:** Shannon Brown
**Requires:** None
**Source:** background_music.zip from dragonprime-reborn.ca

## Summary
Plays a looping music file on the login (home) page via an HTML `<embed>` tag.

## Resurrection compatibility
**Not planned for conversion.** It plays music automatically on the login page.

## What it does
On the home page it outputs a centred embedded player for `http://` + `trackurl`, looping, with the caption "Login Page Background Music:" and the track name.

## Settings
| Setting | Description | Default |
|---|---|---|
| trackname | Name of the music | (empty) |
| trackurl | URL of the embedded file, without `http://` | (empty) |

## Player preferences
None.

## Hooks
- `index`: outputs the embedded player.

## Database & files
No tables. Loads whatever URL the admin sets.

## Notes
- `http://` is always prefixed, so HTTPS sources cannot be used and on an HTTPS site the file is blocked as mixed content.
- `<embed>` for audio is obsolete; modern browsers usually do not autoplay it. The player is output even when `trackurl` is empty.
