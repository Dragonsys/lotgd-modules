# Test Pattern

`improbable-island/modules/colourtest.php` · **Category:** Administrative · **Version:** 2008-11-22 · **Author:** Dan Hall
**Requires:** None
**Source:** lotgd-archivist/Improbable-Island

## Summary
A superuser tool that prints a line of sample text in every colour code, so an admin can check that all colours are readable on the current template.

## What it does
- Adds "Run a colour test on this template" to the Superuser Grotto.
- The page shows advice on monitor calibration (with a link to normankoren.com) and then one test line per colour code: the code, its CSS class and the sample alphabet/digits/symbols in that colour.
- Covers Improbable Island's extended palette (codes 1–7, ~, !, @, #, $, %, ^, &, ), e/E, g/G, j/J, k/K, l/L, m/M, p/P, q/Q, R, T/t, V/v, x/X, y/Y).

## Settings
None.

## Player preferences
None.

## Hooks
- `superuser` – adds the grotto link.

## Database & files
External link only: `http://www.normankoren.com/makingfineprints1A.html`.

## Notes
- Runs on stock core. Codes that stock 1.1.x does not define will simply print as plain text, which is itself a useful check.
- The run page has no superuser check of its own; it relies on the grotto being the only place the link is offered (forced navigation stops direct access).
- `g` and `G` are both labelled `colXLtGreen`.
