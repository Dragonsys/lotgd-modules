# Race - Custom Troll Weapons

`customweapons_troll.php` · **Category:** Races · **Version:** 2.0.1 · **Author:** Christian Rutsch

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Gives Troll characters their own list of weapon names (sticks, clubs, flails, morningstars): in the weapon shop, a
Troll's weapon of damage N gets the Nth name from the `weapons` list, or the last name if the list is too short. In the
village, while the Cities module is active, Trolls lose the weapon shop link unless they are in the Dwarf city (the
`villagename` setting of `racedwarf`).
Needs the `racetroll` and `racedwarf` modules installed and active.

## Installing on Resurrection
1. Copy `customweapons_troll.php` into the game's `modules/` folder.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `customweapons_troll` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'customweapons_troll'` to `resurrection_bundled_modules()` and
   `'customweapons_troll' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| weapons | Comma-separated list of weapon names, one per damage level (no blanks or special characters) | `2Stick, `2Stone, `2Branch, `2Club, `2Stone Club, `2Crude Club, `2Spiked Club, `2Brass Flail, `2Iron Flail, `2Steel Flail, `2Silver Flail, `2Iron Morningstar, `2Steel Morningstar, `2Silver Morningstar, `2Morningstar of Slaughtering |

No player preferences.

## Changes from the original
- Version raised from 1.1 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/customweapons_troll/customweapons_troll.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>`.
- The `weapons` setting's type `textfield` is not a type Resurrection saves (the module could not be configured);
  changed to `text` (one line, at most 255 characters; the default list is 219).
- **The weapon shop is hidden from Trolls only while the Cities module is active.** The original hid it in every
  village except `racedwarf`'s city. Resurrection has no Cities module, so every player is always in the one village
  and the original would have kept Trolls out of the weapon shop for good. Now, without Cities, Trolls shop as
  everyone else does and see their own weapon names; with Cities, the original rule applies.
- Dropped the `hitpoints` preference: nothing ever read or wrote it (doc Notes), so removing it changes nothing.
- The weapon index is read as `(int)($args['damage'] ?? 0) - 1`, and the setting is cast to a string before `explode()`,
  so a missing key or empty setting cannot raise a PHP 8 warning or deprecation.

## Limits on Resurrection
- The race check compares with the literal "Troll"; a renamed or translated Troll race is not recognised (as in 1.1.2).
- With `elis_rareweapons` also active, which hook runs first decides whether a Troll sees the rare name or the Troll
  name (as in 1.1.2).

## Original
The unconverted module and its documentation: [`classic-lotgd/customweapons_troll.php`](../../classic-lotgd/customweapons_troll.php),
[`docs/modules/customweapons_troll.md`](../../docs/modules/customweapons_troll.md).
