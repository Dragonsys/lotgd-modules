# Popular Player Themes

`classic-lotgd/popular_theme.php` · **Category:** Administrative · **Version:** 0.0.1 · **Author:** MarcTheSlayer
**Requires:** None
**Source:** popular_theme_v0.0.1.zip from dragonprime-reborn.ca

## Summary
A small superuser report listing every installed template (theme) and which players use it. Harmless and read-only apart from recording each player's theme.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. It reports which skin each player uses, but the core now has a single template and has removed skins and the template cookie. The module records the template cookie at login and logout and lists `templates/*.htm`. The core always loads `resurrection.htm` (`lib/template.php:37`, `lib/pageparts.php:845-852`), and nothing reads or sets the `template` cookie (`docs/CHANGES-FROM-1.1.2.md`, Phase 5 task 15). With only one template shipped, the report would show nothing useful. These paths are in the Resurrection v1.1.0 source.

## What it does
- Because the chosen theme lives in a browser cookie, the module copies it into a player pref (`skin`) every time a player logs in or out. If the session has no template, the server default (`defaultskin`, normally `jade.htm`) is recorded.
- Grotto: **Mechanics > Popular Player Themes** opens a table of all `templates/*.htm` files, sorted by name, with a count and the names of players whose recorded theme matches. The footer row shows how many unlocked accounts have not logged in or out since install.
- Clicking a theme name sets a template cookie in the admin's browser (via JavaScript) and records it as the admin's own pref, so the admin can try the theme.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| skin | The player's theme (template name without `.htm`) | (empty) |

## Hooks
- `player-login`, `player-logout`: store the current template name in the `skin` pref.
- `superuser`: adds the grotto nav link.

## Database & files
No tables. Reads `module_userprefs` and `accounts`; reads the `templates/` directory.

## Notes
- The JavaScript cookie uses a Unix timestamp as `expires`, which browsers do not accept as a date, so the cookie only lasts for the browser session.
- `opendir('templates')` is called twice; the first handle is never closed (harmless).
- The run page has no superuser check of its own; it is reached only through the grotto link.
