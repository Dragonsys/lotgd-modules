# Uploadavatars

`classic-lotgd/uploadavatars.php` · **Category:** PQcomp · **Version:** 1.12 · **Author:** Lonny Luberts
**Requires:** None
**Source:** uploadavatars98.zip from dragonprime-reborn.ca

## Summary
Adds "Upload Avatar" links to the preferences page that open standalone upload scripts placed in a web folder. The upload scripts have no protection and allow anyone to upload arbitrary files, including PHP code; do not deploy them as shipped.

## Resurrection compatibility
**Not planned for conversion.** Anyone can upload PHP.

## What it does
- When `avatarloc` is set, the preferences page gets two popup navs: **Upload Avatar (gif)** and **Upload Avatar (jpg)**, pointing to `<avatarloc>/uploadgif.php` and `<avatarloc>/uploadjpg.php`.
- Each script shows a file upload form. The file is saved in the same folder under the name the browser sent, and the page prints the resulting URL for the player to paste into their avatar preference (from an avatar module).
- Limits checked: non-empty name, size up to 20,000 bytes, and the browser-supplied MIME type (`image/gif` or `image/jpg`).
- Install: create a world-writable avatar folder on the web server, copy `modules/uploadavatars/uploadgif.php` and `uploadjpg.php` into it, and enter its full URL in `avatarloc`. (The setting note mentions an `index.php`, but the package ships these two files.)

## Settings
| Setting | Description | Default |
|---|---|---|
| avatarloc | Full URL to the avatar folder | (empty) |

## Player preferences
None.

## Hooks
- `footer-prefs`: adds the two upload links.

## Database & files
No tables. Bundled scripts: `modules/uploadavatars/uploadgif.php`, `modules/uploadavatars/uploadjpg.php`.

## Notes
- **Security:** the upload scripts are not part of the game and do no login check. They keep the client's file name and only check the MIME type the client sends, so anyone can upload `shell.php` with `Content-Type: image/gif` and run it on the server. They can also overwrite other players' avatars. Do not install them without rewriting (check extension and image content, generate file names, block script execution in the folder).
- The jpg script requires the type `image/jpg`, but browsers send `image/jpeg`, so normal JPEG uploads are rejected.
- The returned link is printed into HTML without escaping the file name.
