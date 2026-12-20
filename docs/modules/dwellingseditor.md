# Dwelling Editor

`classic-lotgd/dwellingseditor.php` · **Category:** Dwellings · **Version:** 20060109 · **Author:** Sixf00t4
**Requires:** dwellings 20060105
**Source:** Dwellings__dwellings0.zip from dragonprime-reborn.ca

## Summary
The superuser editor for the Dwellings system: list, create, edit and delete dwellings, manage their keys, read their commentary and coffer logs, and edit per-dwelling and per-type object prefs from other dwelling modules.

## What it does
- "Dwelling Editor" link in the Grotto (Editors section) for users with Edit Users rights.
- **Dwelling list**: paged and sortable (by id, name, owner, type, location, status), filterable by owner via "Find Dwellings by User".
- **Per dwelling**: a viewer showing name, description and the dwelling chat (admins can post); Edit Dwelling Details (owner id with a user lookup popup, name, type, location, coffers gold/gems, gold/gem value, status, descriptions); Manage Keys (give and take keys like the owner can); Coffer Log; Delete (removes the dwelling and its keys); module object prefs (`prefs-dwellings`) of other modules; "Moderate Commentary" for users with Edit Comments.
- **Type Pref Editor**: lists dwelling types and edits their `prefs-dwellingtypes` object prefs (e.g. costs from the dwcost modules, PvP and guard settings), with a link to the type module's settings.
- "Add a New Dwelling" creates a dwelling directly.
- In the moderation screen for a dwelling area, adds "To Dwelling Editor".

## Settings
None.

## Player preferences
None.

## Hooks
- `superuser` – editor link.
- `moderate` – "To Dwelling Editor" link while moderating a dwelling.

Provides the hooks `dwellingseditor-main` and `dwellingseditor`.

## Database & files
Reads/writes `dwellings`, `dwellingkeys`, `dwellingtypes`, `cityprefs`, `module_objprefs`. Code in `modules/dwellingseditor/case_<op>.php` and `lib.php` (stored with CR-only line endings); uses the Dwellings sort images.

## Notes
- The run function has no superuser check; it relies on the Grotto link and forced navigation.
- The object-pref save pages use `each()`, removed in PHP 8.
- The create/edit form never outputs a submit button or closing `</form>`; it can only be submitted by pressing Enter in a field.
- The user search and lookup pages put the POSTed search text into SQL unescaped (superuser-only input).
- `dwsave` reports the full SQL text to the page on failure.
