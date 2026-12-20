# Weather

`weather.php` · **Category:** General · **Version:** 3.0.1 · **Author:** Talisman

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Flavor only. Once per game day it picks a random weather (one of 8), a random "unique climate" weather (one of 8) and
a random Shades condition (one of 8). The day's weather is shown on the new-day page, in the village, in the gardens
and on the home page; if the unique climate is turned on, the village named in `microloc` shows the unique-climate
weather instead. The Shades show the Shades condition.

## Installing on Resurrection
1. Unzip `weather.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts `weather.php`
   in `modules/` and this README in `docs/weather/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `weather` 3.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'weather'` to `resurrection_bundled_modules()` and
   `'weather' => '3.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| wxreport | Village weather message (`%s` = weather) | text | `` `n`&Today's weather is expected to be `^%s`&.`n `` |
| weather | Current weather | text | sunny |
| weather1-8 | Weather conditions 1-8 | text | overcast and cool, with sunny periods; warm and sunny; rainy; foggy; cool with blue skies; hot and sunny; high winds with scattered showers; thundershowers |
| enablemicro | Enable unique climate location | bool | No |
| microloc | Unique climate location (the village's name) | text | the game's `villagename` |
| microwxreport | Unique climate weather message | text | `` `n`&The weather elf is predicting `^%s`& today.`n `` |
| microwx | Current unique weather | text | snow flurries |
| microwx1-8 | Custom weather 1-8 | text | snow flurries; clear and cold; snow blizzards; frost; soft falling snow; some great skiing weather; a possibility of snow; fog and frost |
| enableshades | Enable Shades climate conditions | bool | Yes |
| shadeswxreport | Shades weather message | text | `` `n`7The atmosphere in Shades is currently `^%s`&.`n`n `` |
| shadeswx | Current Shades weather | text | raining fire and brimstone |
| shadeswx1-8 | Shades conditions 1-8 (5, "frozen over", is view only) | text | various |
| counter | "Hell has frozen over" counter | int | 0 |

| Preference | Description | Type | Default |
|---|---|---|---|
| gotfight | Received extra torment today (stores the counter value seen) | int | 0 |

## Changes from the original
- Version raised from 2.5 to 3.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 3.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/weather/weather.zip>). Nothing else changed from the tested 3.0.
- Added the entry guard.
- Dropped the closing `?>` at the end of the file.
- `microloc` was a `location` setting, which Resurrection refuses (the module could not be configured); it is now a
  text setting holding the village's name, with the same default.
- Cast the `counter` setting and `gotfight` preference to integers before incrementing and comparing them
  (incrementing an empty string is deprecated in PHP 8.3+).

## Limits on Resurrection
- Resurrection has no Cities module, so there is one village; set `microloc` to its name for the unique climate to
  show there (the default already is).
- As in the original, the "Shades has frozen over" new-day message never shows: the module compares against
  `` `#frozen over. `` (with a period) but stores the condition without one. Even if it matched, no extra torment is
  granted. Left unchanged, as fixing it would only announce a grave fight that never comes.
- As in the original, `enableshades` is never checked (Shades weather always shows), and `weather_test()` is unused.

## Original
The unconverted module and its documentation: [`classic-lotgd/weather.php`](../../classic-lotgd/weather.php),
[`docs/modules/weather.md`](../../docs/modules/weather.md).
