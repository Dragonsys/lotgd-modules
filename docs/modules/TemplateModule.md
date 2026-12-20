# Template Module

`classic-lotgd/TemplateModule.php` · **Category:** Administrative (intended) · **Version:** 0.0.1 · **Author:** Stephen Kise
**Requires:** None
**Source:** lotgd-archivist/lotbd-modules (src)

## Summary
A developer template sketching a proposed declarative module format for a "new core" of Legend of the Blue Dragon. It is not a working module and cannot be loaded: the file has a syntax error.

## Resurrection compatibility
**Not planned for conversion.** A developer template that is not a working module and does not even load (syntax error).

## What it does
Nothing on a live server. The info array describes, in a format no released core reads:
- a `user_text` pref and a `setting` bool with default values (`prefs_values`, `settings_values`),
- an `install` map hooking `village` to `displayTemplateModule()` at priority 51 (prints "Hello, <acctid>, welcome to LotGD!"),
- an `uninstall` message and function `wipeTemplateModule()` (deletes the module's row from `modules`),
- `run` ops `default` and `save` mapped to functions with per-op anonymous/forced-nav flags.

## Settings
| Setting | Description | Default |
|---|---|---|
| setting | Is this server supporting the new core? | false |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| user_text | What do you want this value to be? | SAMPLE TEXT |

## Hooks
None that stock core would register (there is no `TemplateModule_install()`).

## Database & files
`wipeTemplateModule()` deletes from `modules`. No tables.

## Notes
- Line `'category', => 'Administrative',` is a PHP parse error, so including the file breaks the module manager page that scans it. Remove the file from `modules/` or fix the comma if it causes trouble.
- No `_install`, `_uninstall`, `_dohook` or `_run` functions; `defaultTemplateAction` and `saveTemplateAction` are referenced but not defined.
