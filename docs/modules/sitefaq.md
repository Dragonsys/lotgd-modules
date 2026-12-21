# Site FaQs

`classic-lotgd/sitefaq.php` · **Category:** Administrative · **Version:** 1.0 · **Author:** CortalUX
**Requires:** None (uses emoticons if active)
**Source:** Module Packs__modules_all.zip from dragonprime-reborn.ca

## Summary
Lets staff add up to five custom FAQ pages to the game's FAQ table of contents, edited from the grotto. The editing page has no permission check and accepts HTML, so as shipped any logged-in player can rewrite the FAQs.

## Resurrection compatibility
**Not planned for conversion.** Its editor has no access control, so any logged-in player can replace the FAQ pages.

## What it does
- Grotto **Module Configurations > Edit FaQs** lists the five FAQ slots. Each has a link text (shown in the FAQ contents; empty hides it), a title, a body (colour codes and HTML allowed, newlines converted), and an option to replace `*grin*`-style codes with emoticon images when the emoticons module is active (clickable smilies are shown in the editor).
- Players see the non-empty links in the FAQ table of contents (petition.php?op=faq); each opens a popup page with the FAQ text and a link back to Contents.

## Settings
None visible. Hidden settings store each FAQ: `otitle/olink/odata/oemot` (FAQ 1), `t...` (2), `th...` (3), `f...` (4), and `fi...` (5; the declared hidden settings use `fh` but the code uses `fi`).

## Player preferences
None.

## Hooks
- `superuser`: Edit FaQs link (no flag check, shown to everyone who can enter the grotto).
- `faq-toc`: adds the FAQ links to the FAQ contents.

## Database & files
Module settings only. Emoticon images are expected in the game's `images/` folder (from the emoticons module).

## Notes
- **Security:** the module sets `override_forced_nav` and `sitefaq_run()` never checks superuser flags. Any logged-in player can POST to `runmodule.php?module=sitefaq&op=save&dt=o` (or open `op=list`/`op=form`) and replace any FAQ. The body is printed with HTML enabled, so this is stored cross-site scripting against every player who reads the FAQ. Add a superuser check (or remove `override_forced_nav`) before using it.
- The form's addnav has a typo (`sitepaq`), harmless only because forced navigation is overridden.
- `sitefaq_r()` strips escaped quotes, a leftover from magic_quotes.
