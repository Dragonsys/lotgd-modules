# Emoticons

`classic-lotgd/emoticons.php` · **Category:** PQcomp · **Version:** 2.2 · **Author:** Lonny Luberts, Dannic, and CortalUX
**Requires:** None
**Source:** emoticons_2.zip from dragonprime-reborn.ca

## Summary
Replaces `*keyword*` codes in commentary with small smiley images and shows a row of clickable smilies under the chat box, with a popup tool for adding, renaming and deleting emoticons. As shipped its management pages are open to anyone, including logged-out visitors; do not enable without fixing that.

## Resurrection compatibility
**Works on Resurrection v1.1.0, with one part lost.** The clickable smiley bar under the chat box never shows, though the code-to-image conversion still works. The module adds the bar on the `commentarytrail` hook, which the core never fires (it is not in the "Every hook that fires" list at `docs/MODULE-AUTHOR-GUIDE.md:117-141` in the Resurrection v1.1.0 source), while `viewcommentary` (`lib/commentary.php:564`) does fire for the conversion. Moving the bar to another hook would fix it.

## What it does
- **Commentary**: every comment line containing a stroke (e.g. `*grin*`) has it replaced with `<img src='./images/emoticons/grin.gif'/>` for players with `user_display` on. 55 emoticons are inserted at install.
- **Clickable smilies**: a JavaScript row of smiley buttons that append the stroke to the comment box. Shown via the `commentarytrail` hook if you apply the core patch, otherwise as a fallback in the village and grotto footers (until the patch is detected).
- **Emoticon Tools** popup (`op=list`): table of strokes and pictures; users with `canedit` and SU_MANAGE_MODULES get Edit/Delete links plus Add (file upload with a server file name and keystroke). Linked from the grotto ("Module Configurations") for `canedit` users, and from the village "other" nav for users with the SU_DOESNT_GIVE_GROTTO flag.
- **FAQ**: adds "Frequently Asked Questions on Emoticons" to the FAQ table of contents.
- Install grants `canedit` to the installing admin if they have SU_MANAGE_MODULES.
- **Install steps** (readme `modules/emoticons/emoticons_2/readme.txt`): copy the archive folders into the game root and make sure the 55 images are in `images/emoticons/`. The images are not in this repo. Optional core patch (`modules/emoticons/emoticons_2/commentary.patch.txt`): in `lib/commentary.php`, after the `previewtext` form output, add `modulehook("commentarytrail",array());`.

## Settings
| Setting | Description | Default |
|---|---|---|
| everyFooter | Have you done the module patch? (set automatically when the hook fires) | 0 |
| verDone | Game version the patch was last detected on (view only) | It hasn't been |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| user_display | Display emoticons? | 1 |
| user_click | Display clickables in commentary? | 1 |
| canedit | Can this user edit emoticons? | 0 |

## Hooks
- `footer-village` (priority 1), `footer-superuser` (priority 1) – fallback clickable smilies when the core patch is not done.
- `village` – Emoticon Tools link for SU_DOESNT_GIVE_GROTTO users.
- `superuser` – Emoticon Tools link for `canedit` users; resets `everyFooter` after a game version change.
- `commentarytrail` – (needs core patch) clickable smilies, marks patch as done.
- `viewcommentary` – replaces strokes with images.
- `faq-toc` – FAQ link.

## Database & files
- Creates table `emoticons` (`file`, `stroke`, primary key `stroke`).
- Images live in `images/emoticons/`; uploads are written there.
- Helper functions in `modules/lib/emoticons_func.php` (an identical copy is in `modules/emoticons/emoticons_2/modules/lib/`).
- Install deletes same-named files from the old location `images/` (e.g. `images/grin.gif`, `images/rose.gif`) if writable.

## Notes
- **Security (serious):** the module sets `allowanonymous` and `override_forced_nav`, and `run()` performs `add`, `edit` and `delete` with no permission check (only the list page hides the links). Anyone, logged in or not, can:
  - upload files to the server (only the *name* field's extension is checked, not the content, and the name is not stripped of `../`, so files ending in .gif/.jpg/.png/etc. can be written outside `images/emoticons/`);
  - delete any emoticon image (`op=delete&stroke=…&ty=yes`);
  - add or rename strokes. Strokes are printed raw in the list and the clickable-smilies JavaScript, and the stored file name goes into an `<img src='…'>` in every matching comment, giving stored XSS; a short stroke like `a` would also replace every matching letter in all commentary.
  - The `edit` and `delete` pages also echo the `stroke` GET value raw into HTML (reflected XSS).
- `CREATE TABLE … TYPE=MyISAM` is rejected by MySQL 5.5+ (needs `ENGINE=`), so install fails to create the table on modern servers.
- Uninstall's check is inverted (`if (!db_table_exists)`), so the table is never dropped.
- In `emoticons_array()` `$session` is used before `global $session`, so the "missing image file" mail to admins never sends.
- Every comment line runs a `SELECT * FROM emoticons` query (no caching).
