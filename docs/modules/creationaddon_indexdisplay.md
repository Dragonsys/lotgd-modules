# Creation Addon Index Display

`classic-lotgd/creationaddon_indexdisplay.php` · **Category:** Administrative · **Version:** 1.0 · **Author:** Oliver Brendel, based on Creation Addon by Billie Kennedy
**Requires:** None (reads settings of `creationaddon`)
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
Adds "Privacy Policy" and "Terms and Agreements" links to the login (index) page, showing the texts configured in the Creation Addon module.

## Resurrection compatibility
**Not planned for conversion.** It is an add-on for `creationaddon`, which the coreblocker rewrite ([#294](https://github.com/Dragonsys/lotgd-modules/issues/294)) replaces, so I am not converting it.

## What it does
- On `index.php`, under a "Legal" nav heading, adds **Privacy Policy** and/or **Terms and Agreements** when `creationaddon`'s `requireprivacy` / `requireterms` settings are on.
- The links open a full page (with "Back to the index page") showing the `privacy` or `terms` text from `creationaddon`, with newlines converted to line breaks. Without `index=1` the same texts are shown in popup layout.
- Works for logged-out visitors (`allowanonymous`).

## Settings
None (uses `creationaddon`'s `terms`, `privacy`, `requireterms`, `requireprivacy`).

## Player preferences
None.

## Hooks
- `index` – adds the Legal navs.

## Database & files
None. Includes core `lib/nltoappon.php`.

## Notes
- Needs `creationaddon` installed for its settings, but does not declare it in `requires`.
- The file defines `ALLOW_ANONYMOUS` and `OVERRIDE_FORCED_NAV` as true at file level, not only inside the run page. If the module file is loaded before core defines those constants on some page, that page would skip the login/forced-nav checks; the `allowanonymous` info key alone would be enough.
- It pushes undefined `$privacyfooter` / `$termsfooter` into `$args['source']` (null values, notices).
- The terms text is passed through `sanitize_html()` on the full page; the privacy text and the popup versions are output raw (admin-entered, so only a concern if settings editors are untrusted).
