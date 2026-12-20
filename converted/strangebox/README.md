# Strange Box

`strangebox.php` · **Category:** Forest Specials · **Version:** 2.0.1 · **Author:** Jeffrey Riddle-Built with Module Builder by Lonny Luberts

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A once-a-day forest event: the player finds a little box with a button and may push it. Pushing raises or lowers one
stat (charm, hitpoints, attack, defense, gold or gems; a set one or a random one): by `goldchange` for gold,
`hpchange`% of current hitpoints for hitpoints, otherwise by 1. The change is good with about `goodevent`% chance.
A loss that would take the stat to 0 or below does nothing. Attack and defense changes are permanent.

## Installing on Resurrection
1. Unzip `strangebox.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `strangebox.php` in `modules/` and this README in `docs/strangebox/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `strangebox` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'strangebox'` to `resurrection_bundled_modules()` and
   `'strangebox' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| basestat | Stat to base increase and decrease on (Charm, Hitpoints, Attack, Defense, Gold, Gems or Random) | enum | Random (`1`) |
| goodevent | Percent chance the event will be good | range 0-100 | 65 |
| goldchange | Amount to increase or decrease gold | int | 100 |
| hpchange | Percent to increase or decrease hitpoints | range 0-100 | 50 |

| Preference | Description | Type | Default |
|---|---|---|---|
| strangebox | Found the strange box this new day (reset each new day) | bool | 0 |

## Changes from the original
- Version raised from 1.1 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/strangebox/strangebox.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>` at the end of the file.
- The forest event chance was computed (`require_once(...); return strangebox_chance();`), which Resurrection refuses
  at runtime. The event is now registered with the plain chance `"return 100;"`, and a new `collect-events` hook gives
  it, on every draw, the chance `strangebox_chance()` gave in 1.1.2 (100, or 0 once found today). It then shares the
  draw out among the events again exactly as the game's `module_collect_events()` does. An event the game has blocked
  stays at 0.
- **The `basestat` default.** It was `Random`, which is not one of the enum's values (Random is stored as `1`), so
  Resurrection would refuse the default, and in 1.1.2 the event read a missing account field `Random` (nothing ever
  happened until an admin saved the setting). The default is now `1` (Random), and any value that is not one of the
  six stats is treated as Random.
- **Stat bounds.** A loss still happens only when the stat stays above 0, and the result is kept at 1 or more
  (charm, attack, defense, gold and gems are unsigned columns; hitpoints stay at least 1). A negative `goldchange` is
  treated as 0 (it would otherwise have taken gold below 0 on a "gain").
- The hitpoint amount is rounded to a whole number (a float in an integer column is a PHP 8 deprecation, fatal here).
- Settings and the pref are cast to integers and read with the module named; `op` is read as text. The first page
  also answers `op=search`.
- Removed the colour codes from the author text (shown escaped on Resurrection) and the colons from two setting
  labels.

## Limits on Resurrection
- The event chance shown in the module's event list is the registered 100; the chance actually used (0 once found
  today) is set by the `collect-events` hook.
- As in the original, with Random the stat is rolled again on the "Push Button" page (the intro page's roll is not
  kept), and the roll `e_rand(0,100) <= goodevent` gives slightly more than `goodevent`% good results.

## Original
The unconverted module and its documentation: [`classic-lotgd/strangebox.php`](../../classic-lotgd/strangebox.php),
[`docs/modules/strangebox.md`](../../docs/modules/strangebox.md).
