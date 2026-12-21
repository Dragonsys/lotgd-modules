# oasis

`oasis.php` · **Category:** Graveyard Specials · **Version:** 2.0.1 · **Author:** Zachery Delafosse

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A graveyard event: the dead player finds an oasis, where a sprite offers gold, gems or wisdom. Asking for gold or
gems angers her, and the player's soul points and grave fights drop to 0. Asking for wisdom gives two of three gifts
(one time in four all three): 2-4 gems, 300-1500 gold, and a "Continue" link to `newday.php` ("A new life").

## Installing on Resurrection
1. Unzip `oasis.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts `oasis.php` in
   `modules/` and this README in `docs/oasis/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `oasis` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'oasis'` to `resurrection_bundled_modules()` and
   `'oasis' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead. That
   skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/oasis/oasis.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard.
- Dropped the closing `?>` and the blank lines after it at the end of the file (they were sent as output).

## Limits on Resurrection
- **The "A new life" gift does nothing here.** In 1.1.2 a visit to `newday.php` gave a full new day (and brought the
  dead player back) at any time. Resurrection's `newday.php` gives a new day only once per game day, through its own
  POST form; when the day's new day is already done it says "Your normal New Day is already complete for this game
  day" and offers Continue. The link is kept as it was (it is harmless), so the gold and gem gifts work and the third
  gift is only text. A core change would be needed to grant a free new day, which is outside these rules.
- The event's choices stay GET links, as the bundled events' do.

## Original
The unconverted module and its documentation: [`classic-lotgd/oasis.php`](../../classic-lotgd/oasis.php),
[`docs/modules/oasis.md`](../../docs/modules/oasis.md).
