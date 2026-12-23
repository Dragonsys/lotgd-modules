# Superuser List

`classic-lotgd/superuserList.php` · **Category:** Administrative · **Version:** 1.0 · **Author:** Stephen Kise
**Requires:** None (needs the `faq` module to be reachable)
**Source:** lotgd-archivist/lotbd-modules (src)

## Summary
Adds a "Superusers" article to the modular FAQ from Legend of the Blue Dragon, listing chosen staff members with their names and email addresses. It does nothing without the `faq` module.

## Resurrection compatibility
**Not planned for conversion.** `stafflist` does the same job and is not planned either.

## What it does
- Registers a "Superusers" entry in the FAQ article list (`faq-list` hook, priority 5).
- When opened, the `faq` module calls this module's `superuserList()` function, which shows a table of every account whose `display` pref is on, with name and email address, followed by the `description` text.
- Admins choose who appears by setting the `display` pref in each account's module prefs.

## Settings
| Setting | Description | Default |
|---|---|---|
| description | Text shown below the list of superusers | (empty) |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| display | Should this user appear on the list? | 0 |

## Hooks
- `faq-list` (priority 5) – adds the FAQ article link.

## Database & files
Reads `accounts` and `module_userprefs`. No tables.

## Notes
- Depends on the `faq` module (also from lotbd-modules, in this repo), which replaces the core FAQ and dispatches to a function named by `op`. Stock 1.1.x has no `faq-list` hook.
- The `faq` module allows anonymous access, so listed staff email addresses are shown to anyone, including logged-out visitors and scrapers. Consider removing the email column.
- Names and emails are passed through `output(..., true)`, so colour codes in names are rendered.
