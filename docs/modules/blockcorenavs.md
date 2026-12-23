# Core Blocknavs

`classic-lotgd/blockCoreNavs.php` · **Category:** Administrative · **Version:** 1.0.0 · **Author:** Stephen Kise
**Requires:** None
**Source:** lotgd-archivist/lotbd-modules (src)

## Resurrection compatibility
**Not planned for conversion.** It only hides the core nav links listed in one setting. The converted copy is removed.

## Summary
Lets the admin hide any core nav link on every page by listing its URL in a setting. Works on stock 1.1.x.

## What it does
- On every page hit it calls `blocknav()` for each comma-separated entry in the `block` setting, so links to those URLs are removed from the nav menu (for example `lodge.php` or `pvp.php`).

## Settings
| Setting | Description | Default |
|---|---|---|
| block | Which links to block, separated with commas | Separate with commas! |

## Player preferences
None.

## Hooks
- `everyhit`: blocks the listed links.

## Database & files
None.

## Notes
- The default value is the placeholder text "Separate with commas!", which is harmlessly passed to `blocknav()` until you change it.
- With a single entry the value is not trimmed, so a leading space (as the settings form may store) stops it matching; with several entries each is trimmed.
- `blocknav()` matches the link URL; blocking a page link does not stop a player reaching it by other links that use a different query string.
