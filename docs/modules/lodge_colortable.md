# Lodge Color Table

`classic-lotgd/lodge_colortable.php` · **Category:** Lodge · **Version:** 1.0 · **Author:** copied from Darkhorse Tavern
**Requires:** None
**Source:** lotgd-archivist/lotgd_avanae (modules)

## Summary
Adds a colour-code reference page to the Hunter's Lodge with a box to preview text in colour. Small and harmless, but it calls an output method that stock 1.1.x does not have.

## What it does
- Lodge: "Color Table" under a "Colors" nav header (free, no points).
- The page lists every colour code from the core colour map with an example in that colour, then a "Try" text field that shows the entered text both escaped and rendered with colours. Back nav to the lodge.

## Settings
None (only an empty title row).

## Player preferences
None.

## Hooks
- `lodge` – Color Table nav.

## Database & files
None.

## Notes
- Uses `$output->get_colormap_escaped_array()`, which the stock 1.1.x output code does not provide; on a stock server the page fails with a call to an undefined method. The commented-out line in the source shows a hard-coded colour list that could replace it.
- Table rows are never closed properly (`$i == 5` can never be true after `% 5`), which only affects the HTML layout.
