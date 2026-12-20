# Lich Encounter

`lichencounter.php` · **Category:** Graveyard Specials · **Version:** 2.0.1 · **Author:** Eth

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A graveyard event for dead players. A lich asks for a gem. The player can give it or decline. Giving it (one chance in
three each): one more torment and 4 to 10 favour; or just one more torment (the lich tricks the player); or 1 to 3
permanent hitpoints. The lich is met once a day (a given gem uses the meeting up; declining does not).

## Installing on Resurrection
1. Unzip `lichencounter.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `lichencounter.php` in `modules/` and this README in `docs/lichencounter/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `lichencounter` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'lichencounter'` to `resurrection_bundled_modules()` and
   `'lichencounter' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| lichchance | Chance of encountering the lich (the event's weight against the other graveyard events) | int | 50 |

| Preference | Description | Type | Default |
|---|---|---|---|
| seenlich | Has the player given the lich a gem today | bool | 0 |

## Changes from the original
- Version raised from 1.1 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/lichencounter/lichencounter.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard and dropped the closing `?>`.
- **The event now shows.** The original's `switch($type)` had `case grayeyard:` (a misspelt bare word, never equal to
  "graveyard"), so the lich never appeared (a fatal error in PHP 8). It is `case "graveyard":`.
- **The event chance.** The original registered the event with `"require_once(\"modules/lichencounter.php\"); return lichencounter_test();"`, which Resurrection refuses
  (an event chance must be a plain number). The event is registered with `return 100;` and the `collect-events` hook gives it
  the chance the function computed (the `lichchance` setting kept between 0 and 100, or 0 once the lich was met today) and
  shares the draw out again as the game does.
- **A gem is checked when it is taken.** "Give Gem" is a link and took a gem on any visit of its address, with or without a
  gem (the gems could go below 0, an error on strict MariaDB), and gave its prize as often as it was loaded. It now needs a
  gem and a lich not yet met today; otherwise the lich is gone and nothing is taken. The event ends (`specialinc` is
  cleared) on every way out, so the address cannot be used again after the encounter.
- The prizes (torments, favour, hitpoints) are added as whole numbers; the "hitpoint(s)" wording was tidied.

## Limits on Resurrection
- As the game's events work, the choices ("Give Gem", "Decline") are links in the event page, as in the original; the
  protection against repeating them is the checks above.

## Original
The unconverted module and its documentation: [`classic-lotgd/lichencounter.php`](../../classic-lotgd/lichencounter.php),
[`docs/modules/lichencounter.md`](../../docs/modules/lichencounter.md).
