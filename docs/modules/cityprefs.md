# City Preferences Addon

`classic-lotgd/cityprefs.php` · **Category:** General · **Version:** 20070417 · **Author:** Sixf00t4
**Requires:** None
**Source:** Cities__cityprefs0.zip from dragonprime-reborn.ca

## Summary
A library/editor module that gives each city an id so other modules can store per-city settings (`prefs-city` object prefs). Required by cityleaders, cityfunds, cityimages, citypropvalue, cityevents, city_weather and others.

## What it does
- **Install**: creates the `cityprefs` table and adds the capital (module `none`) plus every location reported by the `validlocation` hook, recording which module owns each city (looked up from a `villagename` module setting).
- **Grotto** (SU_EDIT_USERS): "City Prefs" under Editors.
  - City list with id, name, module and an Edit link; "Auto-add new cities" adds any new valid locations.
  - Per city: a nav list of every module with `prefs-city`; choosing one shows a form to edit that module's settings for this city. Also links to the owning module's settings, superuser travel to the city, "Edit city name and module" (only changes the mapping, not the city), and "Delete this city" (removes the mapping row).
- **Village renames** (`changesetting` on `villagename`) update the table.
- Other modules use `modules/cityprefs/lib.php`: `get_cityprefs_module()`, `get_cityprefs_cityid()`, `get_cityprefs_cityname()`.

## Settings
None.

## Player preferences
None.

## Hooks
- `superuser`: editor link.
- `changesetting`: renames a city in the table.

## Database & files
- Creates table `cityprefs` (cityid, module, cityname). Uninstall drops it and deletes **all** `module_objprefs` rows with objtype `city`, including data of other modules.
- `modules/cityprefs/lib.php`: lookup functions. `modules/cityprefs/cityprefs/lib.php` is an identical archive copy. City Creator ships a replacement lib (`modules/city_creator/cityprefs/lib.php`) that points these lookups at its `cities` table.

## Notes
- `run()` has no `check_su_access()`; it relies on the grotto link and forced navigation.
- The "edit city" form posts the name and module straight into SQL unescaped, and the city id from the link is used unquoted (admin-only SQL injection risk).
- Uses `each()` (removed in PHP 8).
- In the city list, the Edit link's `area` parameter uses the last loop value instead of the matched one (it is not used afterwards).
- Uninstalling wipes every module's per-city settings.
