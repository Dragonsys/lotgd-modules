# Mayors House

`mayor.php` · **Category:** Village · **Version:** 2.0.1 · **Author:** Robert

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A village building in the Market Street section. The front office has flavour text with a town clerk (race and name are
settings), the address of the game's forum, two town notices, and a chat area titled "Found a problem?" (section
`mayor`, 20 lines) where players report game errors. "Staff List" shows three staff text settings. It is informational
only.

## Installing on Resurrection
1. Copy `mayor.php` into the game's `modules/` folder.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `mayor` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'mayor'` to `resurrection_bundled_modules()` and
   `'mayor' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| where | Where is the Mayors House (village name; not used, see Limits) | string, 25 | the server's village name |
| clerk | Race of the town clerk | text | Troll |
| clerkname | Name of the town clerk | text | Teddy |
| forumurl | URL of the game's forum | text | http://www.mywebsite.com/forum |
| notice1 | A town notice | text | none at the moment - all is well |
| notice2 | A second town notice | text | none at the moment - all is well |
| staff | Main admin | text | Admin Robert |
| staff1 | Admins | text | Admin: |
| staff2 | Moderators | text | Moderators: |

No player preferences.

## Changes from the original
- Version raised from 1.2 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/mayor/mayor.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>`; added `require_once("lib/http.php")`.
- `where` was a `location` setting, a type Resurrection refuses (the module could not be configured); it is now a
  `string` holding the village name, with the same default.
- The heading used `<font size='+1'>`; it is now the game's larger-text helper (`resurrection_presentation('larger')`).
- Removed the `newday-runonce` case from `mayor_dohook()`. It used an undefined `$vloc` (a fatal error on PHP 8) and a
  `place` setting that does not exist, and the hook was never registered.
- The `village` hook reads its `marketnav` arguments with defaults; every `get_module_setting()` names the module and
  the settings are read as text.

## Limits on Resurrection
- The `where` setting is read by nothing (as in the original, the doc's Notes): the Mayor's House appears in every
  village, not only the one named.
- The forum address is shown as text, not as a link.

## Original
The unconverted module and its documentation: [`modules/mayor.php`](../../modules/mayor.php),
[`docs/modules/mayor.md`](../../docs/modules/mayor.md).
