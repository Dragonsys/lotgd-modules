# St. Patrick's Day Leprechaun

`stpatsday.php` · **Category:** Forest Specials · **Version:** 2.0.1 · **Author:** Robert - Talisman

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A short three-step forest quest. Over three sightings a player meets a young leprechaun who lost his pot of gold, finds the pot, and returns it. The leprechaun then offers a wish of gold or gems. Four times in six he pays the chosen reward; otherwise he runs off and drops a smaller amount. News lines are posted. One sighting in four is only a glimpse of a leprechaun and does not move the quest on.

## Installing on Resurrection
1. Unzip `stpatsday.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `stpatsday.php` in `modules/` and this README in `docs/stpatsday/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `stpatsday` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'stpatsday'` to `resurrection_bundled_modules()` and
   `'stpatsday' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| repeat | Number of times to find | 1 |
| minpot | Minimum reward (gold) | 950 |
| maxpot | Maximum reward (gold) | 2900 |
| mingems | Minimum gem reward | 2 |
| maxgems | Maximum gem reward | 5 |
| rungold | Gold paid if Leprechaun runs | 275 |
| rungems | Gems paid if Leprechaun runs | 2 |

Preferences: `stage` (stage of the quest, 0) and `done` (times completed, 0).

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/stpatsday/stpatsday.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard and dropped the closing tag.
- Every setting and preference read is cast to a number, so an empty value counts as 0 instead of throwing on PHP 8.
- The two "Settings" and "User Prefs" heading entries are now written `Title,title` as the settings page expects.
- The run-off news line used an undefined variable (`$pay`) and printed the player's name by joining it into the text. It now passes the name and the amounts as arguments and reads "claimed N gold and M gems from a cheating Leprechaun". The reward news line is built the same way.
- The gem reward now uses a random number from `mingems` to `maxgems`. The original used `mingems` for both ends, so `maxgems` did nothing; this is a judgment call to match the setting's description.
- A wish that is not gold or gems (a typed address) no longer pays anything: the leprechaun asks again with the Gold and Gems links.
- A wish or a search address pressed before the quest reached that stage is treated as the start of the event, not as a reward.
- Gold and gem rewards write a debug log line, as the original did, now with the numbers cast.

## Limits on Resurrection
- The event is a random forest event with a chance of 100 and no date limit, as in the original. Activate the module only for the St. Patrick's Day period.
- The wish choices are GET links, as the game's own random events use.

## Original
The unconverted module and its documentation: [`classic-lotgd/stpatsday.php`](../../classic-lotgd/stpatsday.php),
[`docs/modules/stpatsday.md`](../../docs/modules/stpatsday.md).
