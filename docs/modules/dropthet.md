# Drop the T

`classic-lotgd/dropthet.php` · **Category:** Administrative · **Version:** 1.0 · **Author:** Eric Stevens
**Requires:** None
**Source:** lotgd-archivist/lotgd_1.x (1.0.6+classic+jt+ext/modules)

## Summary
A joke text filter from lotgd.net: it wraps every letter "t" in game text in the `` `t `` colour code so it can be greyed out ("drop the T"). Enable it only as a deliberate gag.

## Resurrection compatibility
**Not planned for conversion.** It is flavour or a joke and has no gameplay.

## What it does
- Through the core `holiday` text hook (used for holiday text effects), every `t` and `T` in output text, except titles, is surrounded by `` `t `` colour codes.
- Adds a style rule to every page and popup making `<em>` elements grey (#999999) and non-italic.
- Players who set the core "no holiday cheer" preference are not affected (the core skips the `holiday` hook for them).

## Settings
None.

## Player preferences
None.

## Hooks
- `holiday`: inserts the colour codes around each "t".
- `everyfooter`, `footer-popup`: adds the `<em>` style via the `headscript` slot.

## Database & files
None.

## Notes
- On stock 1.1.x `` `t `` is the light brown colour, so the letters are coloured rather than greyed; the `<em>` style suggests the original server mapped `` `t `` to `<em>`.
- Replacing inside all text can also hit letters within colour codes or HTML passed through the hook.
