# marriage_faq FAQ addon

`classic-lotgd/marriage_faq.php` · **Category:** marriage · **Version:** 1.0 · **Author:** CortalUX, overhauled by Oliver Brendel
**Requires:** marriage 1.1 ("Marriage Module by CortalUX, overhauled by Oliver Brendel")
**Source:** marriage0.zip from dragonprime-reborn.ca

## Summary
A small add-on that moves the marriage FAQ out of Oliver Brendel's "overhauled" marriage module into its own module, linked from the petition FAQ page. It has a serious file-inclusion hole (see Notes) and should not be enabled as shipped.

## Resurrection compatibility
**Not planned for conversion.** I decided not to convert this one. It only plugs into a marriage module, and the marriage modules are not planned either.

## What it does
- Adds "Frequently Asked Questions on Marriage" to the FAQ table of contents (petition.php?op=faq).
- The FAQ popup answers six fixed questions (what marriage is, where to marry, divorce, same-gender marriage, wedding rings and their price, where to see married couples), reading the `marriage` module's settings (`all`, `oc`, `chapelloc`, `flirttype`, `lall`, `loveloc`, `sg`, `gvica`, `cost`) and the Old Church location from `oldchurch`.
- The download archive (marriage0.zip) also contains the full overhauled marriage module; its page files are kept for reference in `modules/marriage_faq/marriage/` and are not loaded by this module.

## Settings
None.

## Player preferences
None.

## Hooks
- `faq-toc` – prints the FAQ link (via `modules/marriage_faq/dohook/faq-toc.php`).

## Database & files
- No tables.
- `modules/marriage_faq/dohook/faq-toc.php` – the hook code.
- `modules/marriage_faq/faq.php` – the FAQ popup.
- `modules/marriage/marriage_func.php` – overhauled-marriage helper functions (flirt points stored as serialized arrays in `flirtssent`/`flirtsreceived`), required on every run.
- `modules/marriage_faq/Readme.txt` and `modules/marriage_faq/marriage/` – readme and the bundled overhauled marriage module files (install material).

## Notes
- **Local file inclusion:** the module sets `override_forced_nav` and `allowanonymous`, and `marriage_faq_run()` does `require("modules/marriage_faq/$op.php")` with `$op = httpget('op')`. Anyone, even logged out, can request `op=../../<path>` to execute any `.php` file on the server under the module's scope (and on old PHP versions, null-byte tricks for other files). The dohook also builds an include path from the hook name (safe, since hook names are fixed).
- Written for the overhauled marriage module. With the CortalUX `marriage` 3.2 in this repo the version check passes, but `marriage` already adds its own FAQ link, so the FAQ shows twice. The FAQ reads setting `vicarname` from this module (does not exist) instead of `vname` from `marriage`, so the vicar's name is blank.
- The hook file prints a link to `module=marriage_faq` but calls `addnav()` for `module=marriage` (harmless here because forced nav is off).
- Files use short open tags (`<?`); on servers with `short_open_tag` off the module source is printed instead of run. `modules/marriage/marriage_func.php` uses `each()` (removed in PHP 8), and it redeclares functions that `modules/lib/marriage_func.php` and `marriageconvert.php` also declare (fatal if both are loaded in one request).
