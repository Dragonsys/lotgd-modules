# Four Sword

`foursword.php` · **Category:** Forest Specials · **Version:** 2.0.1 · **Author:** Soj Services w/ coding support from L and Kala of dragonprime.net

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A forest event: the player finds a cursed sword in a pedestal, pulls it out and splits into four. Three coloured
copies ("Blue", "Red" and "Purple" plus the player's name) join as fighting companions, each with the player's
current hitpoints, maximum hitpoints, attack and defense. They do not count toward the companion limit and "rejoin
the player's soul" when they die. If the server has companions turned off, the sword cannot be lifted.

## Installing on Resurrection
1. Unzip `foursword.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `foursword.php` in `modules/` and this README in `docs/foursword/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `foursword` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'foursword'` to `resurrection_bundled_modules()` and
   `'foursword' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
Added in the conversion (the original had none); the defaults keep the original's behaviour.

| Setting | Description | Type | Default |
|---|---|---|---|
| chance | Chance to encounter in the forest | range 0-100 | 100 |
| perday | How many times a player can find the sword each day (0 for no limit) | int | 0 |
| strength | Strength of each copy in percent of the player's own stats | range 10-100, step 5 | 100 |

| Preference | Description | Type | Default |
|---|---|---|---|
| found | Times the sword was found today | int | 0 |

## Changes from the original
- Version raised from V1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/foursword/foursword.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>` at the end of the file.
- **It did not compile.** A `break;` outside any loop or switch (in the "cannot lift" branch) is a compile-time fatal
  error on PHP 7 and later, so the module could not even be loaded. It is removed.
- **Defense.** The copies' defense read `$session['user']['defence']` (misspelt), an undefined array key (a PHP 8
  warning, so the page stopped; on old PHP it gave 0). It now reads `defense`, the player's real defense, as the
  original evidently meant ("four versions of yourself").
- **Health.** A companion may not start with more hitpoints than its maximum (the game refuses it and the page stops).
  A player healed above maximum now gives copies at full health. Hitpoints and maximum are at least 1, and every
  statistic is a whole number (`round()` returned floats).
- **Balance.** Three full-strength copies of the player at chance 100 with no daily limit is very strong (the
  copies stay until they die, and finding the sword again restores them). I kept the original's strength, because it
  does not break the game, but added three settings so a server can tone it down: `chance` (default 100, the
  original's), `perday` (default 0, no limit, as the original) and `strength` (default 100%, the original's). The
  chance and the daily limit are applied by a new `collect-events` hook, because Resurrection accepts only a plain
  number as an event chance; the event is registered with `"return 100;"`. The hook shares the draw out among the
  events again exactly as the game's `module_collect_events()` does, and an event the game has blocked stays at 0.
  A `newday` hook resets the daily count.
- The companion array is built by a helper, `foursword_copy()`, instead of being written out three times; names, death
  texts, abilities and `ignorelimit` are as before.

## Limits on Resurrection
- The `travel` event registration (chance 20) is kept but never fires: travel events belong to the Cities module,
  which Resurrection does not have.
- The event chance shown in the module's event list is the registered 100; the chance actually used is the `chance`
  setting (or 0 once the daily limit is reached), set by the `collect-events` hook.
- As in the original, the text says the player grabs the sword before the "cannot lift" lines when companions are off.

## Original
The unconverted module and its documentation: [`classic-lotgd/foursword.php`](../../classic-lotgd/foursword.php),
[`docs/modules/foursword.md`](../../docs/modules/foursword.md).
