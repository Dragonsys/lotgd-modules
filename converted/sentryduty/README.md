# Sentry Duty

`sentryduty.php` · **Category:** Village Specials · **Version:** 2.0.1 · **Author:** Robert

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A village event where the Mayor drafts the player for guard duty once per dragon kill. If the player has at least 3
forest fights left and has not done duty since their last dragon kill, they must report to the Guard Tower, which costs
`turns` forest fights (2 by default) and adds a news line; otherwise one of four flavour messages is shown. The new day
reminds the player whether duty has been done, and a dragon kill clears it.

## Installing on Resurrection
1. Unzip `sentryduty.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `sentryduty.php` in `modules/` and this README in `docs/sentryduty/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `sentryduty` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'sentryduty'` to `resurrection_bundled_modules()` and
   `'sentryduty' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| turns | Turns lost doing duty | range 2-10 | 2 |
| vnamef | Name of the woman the player waves hello to | string | Violet |
| vnamem | Name of the man the player waves hello to | string | Seth |

| Preference | Description | Type | Default |
|---|---|---|---|
| didduty | Did the player do Sentry Duty this dragon kill? | bool | 0 |
| totalduty | Total times the player did Sentry Duty | int | 0 |

## Changes from the original
- Version raised from 1.4 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/sentryduty/sentryduty.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard.
- Dropped the closing `?>` at the end of the file.
- `$today++` read an undefined variable (fatal on Resurrection). `didduty` is now set to 1 (as before, in effect) and
  `totalduty` now counts up by one each duty, as its description says (the original always stored 1).
- `$evil`, `$good` and `$alignment` were undefined when the alignment module is not active (fatal on Resurrection);
  they now start at 0, which gives the same neutral text the original printed. The alignment values are cast to integers.
- Cast the `turns` setting to an integer before subtracting it.
- Turns now stop at 0. A player needs only 3 turns to be drafted while the cost can be set up to 10, and Resurrection's
  strict database refuses a negative value for this unsigned column, so the page would have stopped (1.1.2 on
  non-strict MySQL stored 0 as well).
- The two name settings' labels had a comma in them ("Name of female, player waves hello to?"), which is the
  field separator, so the rest of the label was read as the type and Resurrection refused the settings page ("Invalid or
  stale settings"). The labels are reworded without the comma and the type is `text`.

## Limits on Resurrection
- Village events only fire when the game's `villagechance` setting is above 0 (it defaults to 0); this was also true in 1.1.2.
- The alignment module is not part of Resurrection, so the good and evil text variants never show unless such a
  module is added; the neutral text is always used.
- Kept as in the original: the player cannot decline duty.
- The choices stay GET links, as the bundled random events' do.

## Original
The unconverted module and its documentation: [`classic-lotgd/sentryduty.php`](../../classic-lotgd/sentryduty.php),
[`docs/modules/sentryduty.md`](../../docs/modules/sentryduty.md).
