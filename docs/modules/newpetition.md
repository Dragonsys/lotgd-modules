# New Petitions

`classic-lotgd/newpetition.php` · **Category:** Administrative · **Version:** 0.0.1 · **Author:** Stephen Kise
**Requires:** None
**Source:** lotgd-archivist/lotbd-modules (src)

## Summary
An unfinished stub from Legend of the Blue Dragon meant to replace the petition form and viewer. Only module info and hook registration exist. Do not enable it.

## Resurrection compatibility
**Not planned for conversion.** It is an unfinished stub that does nothing.

## What it does
Nothing. Comments describe the plan: add title, attachment, reply status and JSON responses to the petitions table; rewrite the petition form with a title, file attachment and Google reCAPTCHA; replace the petition viewer; categorised petition counts in the header; creating/forwarding petitions from mail.

## Settings
| Setting | Description | Default |
|---|---|---|
| recaptcha_key | Key for the reCAPTCHA form | (empty) |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| open_petitions | Array of open petitions (view only) | [] |

## Hooks
Registered but unhandled (no `newpetition_dohook()`):
- `petition-form`
- `header-viewpetition`
- `everyheader`
- `mailfunctions`

## Database & files
None. The petitions table changes are only described in comments.

## Notes
- `newpetition_install()` does not `return true`. There is no `_dohook` or `_uninstall` function; because `everyheader` is registered, the core would try to call the missing `newpetition_dohook` on every page. `mailfunctions` is a Blue Dragon hook.
