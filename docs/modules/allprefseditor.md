# Allprefs Editor

`classic-lotgd/allprefseditor.php` · **Category:** Administrative · **Version:** 1.0b · **Author:** DaveS, modified by MarcTheSlayer
**Requires:** None (useful only with modules that use the "allprefs" system)
**Source:** allprefseditor0.zip from dragonprime-reborn.ca

## Summary
An editor page for DaveS-style modules that keep all their prefs in one serialized "allprefs" value. Each such module draws its own editor on this page. It also includes a helper library for module authors.

## What it does
- Edit Users staff get "Allprefs Editor" in the grotto (Editors section) and on the core user editor page.
- The page shows the current user and calls the `allprefs` hook. Each supporting module (Bakery, Lumberyard, Jobs Plus, Lost Ruins and others listed in the readme) adds its own editing section.
- A search box finds another player by name (fuzzy `%a%b%` match, unlocked accounts, up to 100 results).
- The last edited user's ID is remembered in `editid`.
- **Install extra:** the readme says to copy the `lib` folder into `modules/` so that `modules/lib/allprefs.php` exists. It provides `get_module_allpref`, `set_module_allpref`, `increment_module_allpref` and `clear_module_allpref` for module authors.

## Settings
| Setting | Description | Default |
|---|---|---|
| editid | ID of the last person edited | 1 |

## Player preferences
None.

## Hooks
- `footer-user`: link on the user editor.
- `superuser`: grotto link.

## Database & files
Reads `accounts`. Bundled: `modules/allprefseditor/lib/allprefs.php` (to be placed at `modules/lib/allprefs.php`) and `modules/allprefseditor/readme.txt`.

## Notes
- Provides the `allprefs` hook.
- The posted search name and the `userid` value go into SQL unescaped (staff-only).
- The run page does not check Edit Users itself and counts on the navigation.
