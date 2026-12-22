# Specialty Core System

`classic-lotgd/specialtysystem.php` · **Category:** Specialty System · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** None
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
Shinobi Legends' framework for "chakra" specialties. All characters on it have the core specialty code `SS`; the actual specialties are small add-on modules (`specialtysystem_*`) that register with it. A character can hold skill points in several add-ons and spends one shared chakra pool on all of them. It is a base module: it does nothing visible without add-ons, and parts of it depend on Shinobi Legends core changes.

## Resurrection compatibility
**Not planned for conversion.** It is the Shinobi Legends chakra framework, and parts of it depend on changes to that game's core.

## What it does
- **Registering add-ons**: add-on modules answer the `specialtysystem-register` hook. A megauser clicks "Refresh Specialty System Add-Ons" in the grotto (Mechanics), which empties the `specialtysystem` table and re-inserts every registered add-on.
- **Choosing at the new day** (players without a specialty): lists every add-on whose `dragonkill_minimum_requirement` the player meets (−1 hides it, used for always-on basics). Add-ons with stat requirements show them in green/red and are unselectable if any stat is too low. Choosing sets specialty `SS`, makes that add-on "active", gives it 1 skill point and shows its long description. Every add-on with `basic_uses` gets that many skill points too.
- **Chakra pool**: total skill points across add-ons is the daily maximum; `uses` counts what has been spent. Each new day `uses` is set to −(`specialtybonus` + intelligence/10), i.e. bonus chakra on top of the skill points, with a message naming the active specialty.
- **Level-ups** (`incrementspecialty`): the point goes to the add-on whose colour matches the level-up colour (yellow `` `^ `` goes to the active add-on), with a message showing points in that add-on and in total.
- **Fights**: one "Chakra (N points)" heading, then each add-on's headline and skills. Each add-on module supplies `<module>_fightnav()` and `<module>_apply($skillname)`. The nav list is cached per player and cleared after any skill use, level-up or new day.
- **Dragon kill**: all skill points, uses and the cache are wiped.
- Also answers `specialtynames` (name of the active add-on, also on bio pages), `specialtymodules` and `specialtycolor` for code `SS`.

## Settings
| Setting | Description | Default |
|---|---|---|
| nospecs | Disable specialty selection after DK and set to 'SS' for this system | 0 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| uses | Use recordings (chakra spent today) | (view only) |
| cache | Fightnav cache | (view only) |
| data | Internal data: active add-on and skill points per add-on | (view only) |

## Hooks
- `newday-intercept` – meant to handle `nospecs` and the `ssystem` choice (dead, see Notes).
- `choose-specialty` (priority 100), `set-specialty` (priority 100) – selection screen and setup.
- `fightnav-specialties` (priority 10), `apply-specialties` (priority 100) – fight navs and skill dispatch.
- `newday` – resets uses and grants the bonus.
- `incrementspecialty` – adds skill points.
- `specialtynames`, `specialtymodules`, `specialtycolor` – code `SS` info.
- `dragonkill` – wipes points.
- `superuser` – the Refresh nav.

## Database & files
- Creates table `specialtysystem` (spec_name, spec_colour, descriptions, modulename, fightnav/newday/dragonkill flags, `dragonkill_minimum_requirement`, `stat_requirements`, `noaddskillpoints`, `basic_uses`). Uninstall drops it and clears `SS` specialties.
- `modules/specialtysystem/datafunctions.php` – read/write the `data` pref and the cached add-on list.
- `modules/specialtysystem/functions.php` – chakra math and helpers add-ons use to build fight navs.
- `modules/specialtysystem/register.php` – the refresh/registration routine.
- `modules/specialtysystem/uninstall.php` – helper for add-ons to remove their row.

## Notes
- **Registration is broken as shipped:** `register.php` inserts a `race_requirements` column that the install table definition does not create, so the Refresh insert fails and no add-ons get registered until that column is added.
- The hook is installed as `newday-intercept` but handled as `case "newdayintercept"`, so `nospecs` and the `ssystem` handling there never run.
- `modules/specialtysystem/uninstall.php` defines a function named `specialtysystem_uninstall()`, the same name as this module's own uninstall function. Add-ons include it in their uninstall; if `specialtysystem.php` is loaded in the same request PHP stops with "cannot redeclare".
- `specialtycolor` reads `$spec['spec_colour']` from an array keyed by module name, so it always returns nothing.
- `apply-specialties` does `require_once("modules/$module.php")` and calls `$module_apply()` with `skillmodule` from the fight URL. Forced navigation prevents tampering, but the value is not checked against the registered add-ons.
- On `bio.php`, `specialtynames` puts the `char` URL value into SQL unescaped (`login='$login'`); the URL is protected by forced navigation.
- New-day bonus uses `$session['user']['intelligence']`, and add-ons use strength/constitution/intelligence; these are Shinobi Legends account fields, not stock 1.1.x.
- `array_shift(specialtysystem_getspecs(...))` passes a function result by reference (notice).
- Used by `sevenstar` and add-ons such as `specialtysystem_basic` and `specialtysystem_earth`.
