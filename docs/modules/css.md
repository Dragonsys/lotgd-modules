# CSS

`classic-lotgd/css.php` · **Category:** Administrative · **Version:** 1.0.0 · **Author:** Stephen Kise
**Requires:** None
**Source:** lotgd-archivist/lotbd-modules (src)

## Summary
A helper from Legend of the Blue Dragon that lets other modules add a stylesheet to every page. Modules return `['Name' => 'file']` from a `css` hook and this module inserts `<link rel='stylesheet' href='modules/css/file.css'>` into the page head. Needed by `donationBar` and `faq`.

## Resurrection compatibility
**Not planned for conversion.** It is a Legend of the Blue Dragon helper that injects stylesheets into the page head, and Resurrection Enhanced has its own styling. donationBar, which needs it, is not planned, and faq would have to be converted to work without it.

## What it does
- On every page header (and popup header) it calls the `css` hook, then inserts one stylesheet link per returned entry after the `{script}` placeholder of the template's `header` (or `popuphead`).
- Stylesheets are loaded from `modules/css/<file>.css`, so a module's CSS file must be copied there (for example `modules/donationBar/css/donationBar.css` to `modules/css/donationBar.css`).

## Settings
None.

## Player preferences
None.

## Hooks
- `everyheader`: adds stylesheet links to the main template header.
- `header-popup`: same for popup windows.

Provides hook `css` for other modules.

## Database & files
No tables. Expects stylesheets in `modules/css/`.

## Notes
- Uses `declare(strict_types=1)` and typed signatures (PHP 7+).
- Works only if the template's header contains `{script}` and the hook runs before the core copies `$template['header']` for the page; check this on your core if the stylesheets do not appear.
- It runs the `css` hook on every page view.
