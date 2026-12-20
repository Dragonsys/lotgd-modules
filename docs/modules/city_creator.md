# City Creator

`classic-lotgd/city_creator.php` · **Category:** Cities · **Version:** 1.0.1 · **Author:** MarcTheSlayer
**Requires:** cities 1.2 (the modified version by MarcTheSlayer)
**Source:** Cities__city_creator_v1.0.1beta.zip from dragonprime-reborn.ca

## Summary
A framework for defining any number of cities from a superuser editor instead of one module per city. Each city has its own texts (village, stables, armour and weapon shops, mercenary camp, PvP news), travel type, chat on/off, and lists of village navs and modules to block. It replaces the travel list of the cities module and provides hooks used by city_prerequisites and city_routes.

## What it does
- **Superuser grotto** (SU_EDIT_USERS): "City Creator" under Actions/Creators.
  - Main page: table of cities with Edit, Activate/Deactivate, Delete (only for inactive cities), Visit (superuser travel), travel type, routes (if city_routes is active), requirements (from the `cityrequirements` hook) and author. Sortable by id or name.
  - Deleting a city moves everyone located there to the capital, fires `citydeleted` and deletes the city's object prefs.
  - Add/Edit form: name, type, author, active, chat, travel (safe/dangerous/off), all the custom text fields, nav blocking (core village pages plus free-form nav list), module blocking ("block all" plus exceptions), and every installed module's `prefs-city` object prefs. Renaming a city updates the location of all players in it.
  - "Eric Stevens' Cities": installs Romar, Glorfindal, Qexelcrag and Glukmoore with the texts of the four core race modules.
  - ReadMe page with setup instructions.
- **In game**:
  - `travel`: builds the "Safer Travel" / "More Dangerous Travel" lists from active cities; each destination goes through the `cityprerequisite` hook so other modules can block it. Developers (SU_DEVELOPER) get a "Superuser Travel" list to every city.
  - Village pages: replaces village text and nav headings with the city's custom text, uses a per-city chat section `village-<name>`, blocks the configured navs and modules, and can disable chat.
  - Stables, armour, weapons and mercenary camp texts are replaced per city (with `%N`, `%A`, `%W`, `%T`, `%L` placeholders).
  - PvP start message and win/loss news per city.
  - Adds active cities to valid locations, forest/stable/camp location lists and the moderation list.
  - Remembers which city's inn the player logged out in (`cityinn`) and puts them back there on login.
- **Install**: creates the `cities` table and, if the cityprefs module is not active, adds the capital (`villagename`) as the first city. If cityprefs is active but not version 1.1.0, it warns that the modified cityprefs from the zip must be uploaded.
- **Setting `transfer`**: set to Yes once, before creating cities, to copy all rows from the `cityprefs` table (keeping their ids so existing object prefs still match). It then sets itself to Done.
- Readme: `modules/city_creator/ReadMe.txt` (the modified cities 1.2 and cityprefs 1.1.0 it refers to are not in this folder). `modules/city_creator/cityprefs/lib.php` is the replacement `lib.php` for the cityprefs module, redirecting its lookups to the `cities` table.
- **Uninstall** moves every player to the capital and drops the `cities` table.

## Settings
| Setting | Description | Default |
|---|---|---|
| transfer | Transfer the 'cityprefs' cities over (No / Yes / Done); do it only once, first | 0 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| cityinn | City name of the inn the player last entered | (empty) |

## Hooks
- `header-superuser`: editor link.
- `changesetting`: renames the capital row when `villagename` changes; runs the cityprefs transfer.
- `cityinvalidatecache`: clears its caches.
- `everyhit-loggedin` (priority 5): blocks/unblocks modules in the village.
- `header-village` (priority 5): blocks configured navs.
- `villagetext`, `stabletext`, `armortext`, `weaponstext`, `mercenarycamptext` (priority 10): custom texts.
- `travel` (priority 10): builds the travel nav list.
- `validlocation`, `validforestloc`, `stablelocs`, `camplocs`: location lists.
- `moderate`: adds city chat sections to moderation.
- `blockcommentarea`: disables chat in cities with chat off.
- `pvpstart`, `pvpwin`, `pvploss`: per-city PvP texts.
- `player-login`, `innrooms`: inn location fix.
- `showformextensions`: registers the `citytextarea` form field type.
- Provides hooks: `cityprerequisite`, `cityvalidlocations`, `cityrequirements`, `citydeleted`, `cityinvalidatecache`.

## Database & files
- Creates table `cities` (cityid, cityname, citytype, cityauthor, cityactive, citychat, citytravel, serialized text/block columns, module). Dropped on uninstall.
- City-specific settings of other modules are stored as module objprefs of type `city`.
- Helper files in `modules/city_creator/`: `city_creator_install.php`, `city_creator_functions.php`, `run/case_*.php` (one per editor op). `modules/city_creator/city_creator/` is an identical duplicate from the archive.

## Notes
- PHP compatibility: uses `mysql_real_escape_string()` (removed in PHP 7) in install, save and city install, and `each()` (removed in PHP 8) in the save and edit pages.
- `run()` does not call `check_su_access()`; access relies on the grotto link plus forced navigation. It includes `run/case_$op.php` based on the link's op.
- **Bug:** in `everyhit-loggedin`, the branch for blocking individual modules (without "block all") reads `$row['cityblocks']` instead of `$row['cityblockmods']`, so per-module blocking only works together with "block all".
- Saved nav keys are stored as `forest`, `stables`, etc., but the `validforestloc`/`stablelocs`/`camplocs` code checks for `forest.php` and only excludes a city when both "all" and that key are set, so cities with those navs blocked still appear in those location lists.
- The save page unserializes the posted `oldvalues` field (admin-only form).
- `run/case_installraces.php` belongs to a different module (race_creator); it is not linked from the editor and its form posts to `race_creator`. `run/case_form.php` is an older copy of `case_edit.php` and is not linked either.
