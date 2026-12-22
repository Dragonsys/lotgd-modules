# API

`classic-lotgd/api.php` · **Category:** Administrative · **Version:** 0.1.1 · **Author:** Stephen Kise
**Requires:** None
**Source:** lotgd-archivist/lotbd-modules (src)

## Summary
A small JSON endpoint framework from Legend of the Blue Dragon: other modules register functions through an `api` hook and JavaScript can call them at `runmodule.php?module=api&mod=<module>&act=<action>`. On its own it does nothing useful; in this repo `jQueryCommentary` and `ngchat` register API functions.

## Resurrection compatibility
**Not planned for conversion.** I have no plans to convert this API framework.

## What it does
- Superuser Grotto: "Read the API" nav under Mechanics, which lists every registered module/action with its description.
- Any other request: calls the function registered for `mod`/`act` and prints its return array as pretty-printed JSON, then exits. Unknown pairs return `{"status": false, "errorMessage": "No such module and action pairing exists!"}`.
- The request method and raw request body are placed in the globals `$apiRequestMethod` and `$payload` for the called function.
- Built-in action `api`/`help` returns the list of registered functions.

## Settings
None.

## Player preferences
None.

## Hooks
- `superuser`: "Read the API" nav.

Provides hook `api`: modules add `$args['<module>']['<action>'] = ['functionName', 'description']`.

## Database & files
None.

## Notes
- Sets `allowanonymous` and `override_forced_nav`, so every registered API function can be called by anyone, including logged-out visitors and with any query string. Each registered function must do its own login and permission checks.
- Only registered function names can be called; `mod`/`act` are used as array keys, not as function names.
- Uses PHP 7 typed signatures (`array`, `string`, `bool`); stock 1.1.x runs it fine on PHP 7+. The docs page is also reachable anonymously.
