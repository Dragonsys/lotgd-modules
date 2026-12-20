# FAQ for Friendlist

`classic-lotgd/friendlist_faq.php` · **Category:** Mail · **Version:** 1.0 · **Author:** Oliver Brendel, based on FAQ Central Server
**Requires:** None declared (documents the friend list module)
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
Adds a short FAQ page about friend lists to the in-game FAQ.

## Resurrection compatibility
**Not planned for conversion.** Only documents the `friendlist` module, which is not planned.

## What it does
- Adds "Frequently Asked Questions on Friend Lists" to the FAQ table of contents.
- The popup explains where the friend list is (link at the top of the mail page), what it does (mutual requests, see friends' status and location, ignore players; admin mail still gets through).
- A fourth question about an "online friends" preference is shown only if the setting `allowStat` is on.

## Settings
None declared. The code reads `allowStat` from this module's own settings, which never exist, so question 4 is never shown.

## Player preferences
None.

## Hooks
- `faq-toc`: the FAQ link.

## Database & files
None.

## Notes
- `get_module_setting('allowStat')` has no module name, so it reads this module (probably meant the friend list module's setting).
- Sets `override_forced_nav` so the popup opens from the FAQ; it only prints static text.
