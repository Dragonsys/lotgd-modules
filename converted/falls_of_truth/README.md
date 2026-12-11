# The Falls of Truth

`falls_of_truth.php` · **Category:** Village · **Version:** 2.0.1 · **Author:** Kurt Mills

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A once-a-day village location, linked in the tavern section of the chosen village, where the player faces their "true
self". The text depends on the player's alignment (evil, neutral or good), then a 50/50 roll moves the alignment one
point toward evil or toward good. After that the falls are closed until the next new day. If the village is renamed,
the location setting follows.

## Installing on Resurrection
The converted Alignment Core (`alignment`) must be installed and active first.

1. Copy `falls_of_truth.php` into the game's `modules/` folder.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `falls_of_truth` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'falls_of_truth'` to `resurrection_bundled_modules()` and
   `'falls_of_truth' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| falls_of_truthloc | Where the falls appear (village name) | string | the server's village name |

| Player preference | Description | Default |
|---|---|---|
| seentoday | Has the player been to the falls today | 0 |

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/falls_of_truth/falls_of_truth.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; removed the closing `?>`.
- Declares `"requires"=>array("alignment"=>"1.82|...")`: the module reads and writes the alignment module's settings
  and pref and does nothing useful without it (the doc's Notes). Its hooks (`village`, `newday`, `changesetting`) are
  not page-wide, so the requirement is safe on the dragon point page.
- `falls_of_truthloc` was a `location` setting, a type Resurrection refuses (the module could not be configured); it is
  now a `string` holding the village name, with the same default.
- **Facing your true self is a POST.** 1.1.2 changed `seentoday` and the alignment on the GET of `op=face`. The
  "Face your true self" link is now a button in a form with the game's one-use action token
  (`resurrection_content_form()`); the change runs in `resurrection_player_mutation()` with the player's pref rows
  locked and `seentoday` checked again, so a double click or a replayed form cannot face the falls twice. A second try
  the same day is refused with the original's line ("You can't bring yourself to again today.") and a link back to
  the falls. A GET of `op=face` (a reload) just shows the falls. A press from a page loaded before the day rolled over
  is refused and nothing changes; the falls page (a GET) begins a due new day first
  (`resurrection_checkday_on_rollover()`).
- The alignment is read with `get_align()` from `modules/alignment/func.php` (an integer, the midpoint for a stored
  "none") and the thresholds are cast to integers. The change is written as the current value plus or minus 1 with
  `set_module_pref()`. The original's `increment_module_pref()` threw a TypeError on a stored "none" on PHP 8, and for a
  player with no stored value stored just -1 or +1 instead of moving from the starting value.
- The `changesetting` and `village` hooks read their arguments with `?? ''` defaults.
- `villagenav()` is loaded with `require_once("lib/villagenav.php")`.

## Limits on Resurrection
- Needs the converted Alignment Core module (Resurrection does not ship one).
- The original's text typos ("in you heart", "tobe") are kept.

## Original
The unconverted module and its documentation: [`modules/falls_of_truth.php`](../../modules/falls_of_truth.php),
[`docs/modules/falls_of_truth.md`](../../docs/modules/falls_of_truth.md).
