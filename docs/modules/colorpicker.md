# Color Picker

`classic-lotgd/colorpicker.php` · **Category:** Administrative · **Version:** 0.1.0 · **Author:** Stephen Kise
**Requires:** None
**Source:** lotgd-archivist/lotbd-modules (src)

## Summary
An unfinished Legend of the Blue Dragon tool for defining new colour codes from the Superuser Grotto. It relies on a `color-codes` hook that stock 1.1.x does not have, and the CSS it writes is invalid, so it has no effect on 1.1.x.

## Resurrection compatibility
**Not planned for conversion.** It is unfinished, and the CSS it writes is invalid.

## What it does
- Grotto: "Edit Colors" under Editors. The page has a colour picker, a one-character code key and a CSS class name; Save stores `key => [class, colour]` as JSON in the `colors` setting.
- On LotBD's `color-codes` hook it would map each key to its class and print a `<style>` block for the classes.

## Settings
| Setting | Description | Default |
|---|---|---|
| colors | List of colours as JSON (view only) | [] |

## Player preferences
None.

## Hooks
- `color-codes`: adds the saved codes and prints CSS (LotBD core only).
- `superuser`: "Edit Colors" nav.

## Database & files
None.

## Notes
- Debug output is left in: it prints the literal text "CSS HERE" before the style block and calls `debug()` on the CSS and the code list.
- The generated CSS is `.class { color = '#xxxxxx'; }`, which browsers ignore (should be `color: #xxxxxx`).
- The run page has no superuser check of its own; it relies on the Grotto nav. Posted class and colour values are written unescaped into a `<style>` block, so a staff member could inject markup.
- The preview `div` is never updated (no script).
