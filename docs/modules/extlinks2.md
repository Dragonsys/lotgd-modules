# External Links v2

`classic-lotgd/extlinks2.php` · **Category:** General · **Version:** 2.0 · **Author:** Peter Corcoran based on JT Traub's External Links module
**Requires:** None
**Source:** extlinks2.zip from dragonprime-reborn.ca

## Summary
Adds a JavaScript drop-down menu bar of up to 20 admin-defined external links, grouped by heading, to every page of the game (including the login page). Built on an old Internet Explorer-era DynamicDrive script; check it in current browsers before relying on it.

## Resurrection compatibility
**Not planned for conversion.** Its drop-down menu is inline JavaScript, which Resurrection refuses; `extlinks` gives the same links as plain navs.

## What it does
- On every page hit the module prints a style block, loads `modules/extlinks2/menu.js` (DynamicDrive "Top Nav bar script v2.1") and builds a menu: one top item per distinct heading, with each slot's text/URL as a sub-item. Slots without both text and URL are skipped (their heading may still appear as an empty item).
- A timer re-positions the bar on scroll in Internet Explorer only.
- Configure the 20 slots on the module settings page.

## Settings
For each slot *i* = 1 … 20:

| Setting | Description | Default |
|---|---|---|
| link*i*heading | Nav heading for link *i* | (empty) |
| link*i*title | Text for link *i* | (empty) |
| link*i*link | URL for link *i* | (empty) |

## Player preferences
None.

## Hooks
- `everyhit` – outputs the menu on every page.

## Database & files
- `modules/extlinks2/menu.js` – the menu script; must be reachable by browsers at that path (it is already in place in this repo).

## Notes
- Setting values are written into JavaScript strings without escaping; a quote in a heading, text or URL breaks the menu (admin-entered only).
- `menu.js` installs `window.onerror = return true`, which hides all JavaScript errors on every page.
- Browser detection relies on `document.all`/`document.layers`; modern browsers fall into the `ns6` path.
- See also the simpler `extlinks` module.
