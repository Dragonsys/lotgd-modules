# Merry Christmas

`classic-lotgd/merry_xmas.php` · **Category:** Holidays|Christmas · **Version:** 1.1 · **Author:** Oliver Brendel
**Requires:** None
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
Shows a big rainbow-animated "Merry Christmas, <player name>!" banner on the login (index) page while active.

## Resurrection compatibility
**Not planned for conversion.** I'm leaving out Christmas along with every other holiday or seasonal module on Resurrection Enhanced.

## What it does
- On the `index` hook, it outputs a centered heading "Merry Christmas, <name>!" (the name is only included when a session user exists). A JavaScript RainbowSpan effect cycles the letter colours.
- Skipped when the request path is `forest.php`.

## Settings
None.

## Player preferences
None.

## Hooks
- `index`: prints the banner.

## Database & files
None.

## Notes
- The file starts with raw HTML (`<HEAD><script>…</script></HEAD>`) before the `<?php` tag. That markup is sent to the browser every time the file is included, for example on every page where the module is loaded for hooks and in the module manager, often before the page's own `<html>` output. The banner script depends on that stray block for the `RainbowSpan` function.
- Must be deactivated by hand after the holiday; there is no date check.
