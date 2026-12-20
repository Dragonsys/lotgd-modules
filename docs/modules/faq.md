# Server FAQ

`classic-lotgd/faq.php` · **Category:** Administrative · **Version:** 1.0.0 · **Author:** Stephen Kise
**Requires:** None (needs the `css` module for its stylesheet)
**Source:** lotgd-archivist/lotbd-modules (src)

## Summary
Replaces the core FAQ link with a popup FAQ whose articles are supplied by other modules (in this repo `superuserList` adds a "Superusers" article). **It lets anyone, including logged-out visitors, call any PHP function on the server; do not enable it.**

## Resurrection compatibility
**Not planned for conversion.** It lets anyone run any PHP function. The core may get its own FAQ hook that modules can use instead.

## What it does
- In the village and the shades it hides the core `petition.php?op=faq` link and adds "Read the FAQ!" (opens a popup).
- The popup shows an "Articles" list on the left (Overview plus anything added through the `faq-list` hook) and, on the right, either the `default_message` setting or the output of the article's function.
- An article link is `runmodule.php?module=faq&op=<function>&subop=<argument>`; the module calls `<function>(<argument>)`.
- Install step: copy `modules/faq/css/faq.css` to `modules/css/faq.css` and enable the `css` module.

## Settings
| Setting | Description | Default |
|---|---|---|
| default_message | First message shown in the FAQ | (empty) |

## Player preferences
None.

## Hooks
- `village`, `shades`: replaces the FAQ link.
- `css`: registers `faq.css`.

Provides hook `faq-list` (`['Title' => 'runmodule.php?module=faq&op=function']`).

## Database & files
No tables. Stylesheet `modules/faq/css/faq.css` (originally served from the game's `css/` folder; the `css` module loads it from `modules/css/`).

## Notes
- **Critical security issue:** the module sets `allowanonymous` and `override_forced_nav`, and runs `$op($subOp)` with both values taken straight from the query string. Anyone can request `runmodule.php?module=faq&op=<any PHP function>&subop=<argument>` and run it, for example a shell command function. This is remote code execution without login. Restrict `op` to a whitelist of article functions before using it.
- `$subOp` is undefined when `subop` is absent (notice).
