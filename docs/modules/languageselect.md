# Language Selector

`classic-lotgd/languageselect.php` · **Category:** General · **Version:** 1.0.0 · **Author:** MarcTheSlayer
**Requires:** None
**Source:** languageselect_v1.0.0.zip from dragonprime-reborn.ca

## Summary
Adds a language dropdown to the home (login) page and to the character creation form, using the server's configured language list.

## Resurrection compatibility
**Not planned for conversion.** The game is English only.

## What it does
- **Home page**: unless `hide` is on, shows "Choose a different language" with the languages from the core `serverlanguages` setting. Choosing one sets a `language` cookie for 45 days and reloads the home page.
- **Character creation**: adds a language select to the form, preselected from the cookie or the default language. On account creation it writes the choice into the new account's `prefs`.
- Turning `hide` on or off adds or removes the home-page hooks.

## Settings
| Setting | Description | Default |
|---|---|---|
| hide | Hide homepage language list | 0 |

## Player preferences
None.

## Hooks
- `header-home` (priority 1) – handles the POST and sets the cookie.
- `footer-home` (priority 1) – the dropdown.
- `create-form` – language select on character creation.
- `process-create` – stores the chosen language in `accounts.prefs`.
- `changesetting` – adds/removes the home hooks when `hide` changes.

## Database & files
Updates `accounts.prefs` for the new account.

## Notes
- The POSTed language is stored in the cookie without checking it against the server language list. The module relies on core to reject unknown values.
- `process-create` replaces the whole serialized `prefs` field with just the language. That is fine for a brand-new account but would drop any prefs another `process-create` hook had set.
