# Garden Areas

`gardenareas.php` · **Category:** Gardens · **Version:** 2.0.1 · **Author:** Arvex

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Adds four roleplay chat areas to the gardens, under **Wander**: The Enchanted Lake, Chestnut Tree of Dreams, Rock
Garden of Wishes and Fountain of Souls. Each has a short description, a fairy's reminder that the area is for
in-character roleplay only, and its own 20-line commentary ("Whisper here"). "Return to the Gardens" goes back. The
areas have no gameplay effects. The text was translated from German.

## Installing on Resurrection
1. Copy `gardenareas.php` and the `gardenareas/` folder into the game's `modules/` folder.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `gardenareas` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'gardenareas'` to `resurrection_bundled_modules()` and
   `'gardenareas' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 1.02 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/gardenareas/gardenareas.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>`.
- Translated every visible text into plain English, keeping the colour codes: the module name ("Gartenareale" is now
  "Garden Areas"), the nav heading ("Wandern" is now "Wander"), the four area names and page titles, the
  descriptions, the fairies' reminders, the commentary prompt and talk line ("Hier flüstern" / "flüstert" are now
  "Whisper here" / "whispers", the words the gardens' own commentary uses) and "Return to the Gardens". The file is
  saved as UTF-8 (the original was Latin-1). The op values and comment sections (`see`, `kast`, `stein`, `spring`)
  are unchanged, so existing comments stay where they were.
- The five page files the original included from `modules/arvex/gartenareale/` are now functions in
  `gardenareas.php` (`gardenareas_see()`, `gardenareas_kast()`, `gardenareas_stein()`, `gardenareas_spring()`, and
  the `gardens` hook's links in the hook itself). That folder lay outside the module's own folder and would have
  needed its own entry guards; the module is now one file plus its version history.
- The `moderate` hook named one section, `gardenareas`, in which no comment is ever posted, so moderation showed an
  empty section (doc Notes). It now names the four real sections, each with its area's name.
- Every area's fairy said "the lake" is a place for roleplay, copied from the lake page (doc Notes). Each now names
  its own area (the chestnut tree, the rock garden, the fountain).
- An unknown or missing `op` printed a page with no header (the original only called `page_footer()`). It is now
  refused with "That part of the gardens does not exist." and a link back to the gardens; nothing is changed.
- The version history (`gardenareas/arvex/gartenareale/gardenareas_versionhistory.txt`) is kept in German, re-saved
  as UTF-8.

## Limits on Resurrection
- Commenting works as on the game's own pages: the comment form posts with the game's CSRF token, and Resurrection's
  comment limits (`comment_post_limit`, `postinglimit`) apply.
- `checkday()` still runs on every area page, so a new day starts there as in the original.
- None other known.

## Original
The unconverted module and its documentation: [`modules/gardenareas.php`](../../modules/gardenareas.php),
[`modules/gardenareas/`](../../modules/gardenareas/), [`modules/arvex/gartenareale/`](../../modules/arvex/gartenareale/),
[`docs/modules/gardenareas.md`](../../docs/modules/gardenareas.md).
