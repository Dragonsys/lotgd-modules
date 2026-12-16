# Low Spirits

`lowspirits.php` · **Category:** Inn · **Version:** 2.0.1 · **Author:** Deedee and Mentaloid

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
The inn offers a companion (a woman for a man, a man for a woman, chosen at random each visit). Once a day the player
can pay a few gems to spend time upstairs with them: a quiet room, a warm meal and a few songs by the fire. The visit
lifts the player's spirits (one step per visit, up to "high") and every step up gives one more forest fight. A player who is
already in high spirits is turned away with a kind word, and a second visit on the same day is refused with an excuse.

## Installing on Resurrection
1. Copy `lowspirits.php` into the game's `modules/` folder.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `lowspirits` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'lowspirits'` to `resurrection_bundled_modules()` and
   `'lowspirits' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| cost | Gems a visit costs | int | 2 |
| wenches | Companions offered to men (comma separated) | string, 255 | Ruby,Sophia,Eliza,Charity,Elvira |
| gigolos | Companions offered to women (comma separated) | string, 255 | Bertram,Cecil,Horatio,Victor,Cosmo |
| excuses | Lines for a second visit on the same day (colon separated) | textarea | five lines, as the original |
| excuses2 | Lines when the player's spirits are already high (colon separated) | textarea | three lines, as the original |

| Preference | Description | Type | Default |
|---|---|---|---|
| been | Visits today | int | 0 |

## Changes from the original
- Version raised from 1.3 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/lowspirits/lowspirits.zip>). Nothing else changed from the tested 2.0.
- Version raised from 1.3 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Added the entry guard; dropped the closing `?>`. The four lists had no label and no type (they read as plain text
  with the label "Wenches?"); they now have a label and a type (`string, 255`, `textarea`). Every setting and
  preference call names the module.
- **The visit is a POST.** The inn link went upstairs, took the gems and changed spirits and forest fights on a GET. It
  now opens a page with the companion's offer and one button, "Pay 2 gems", a form with the game's one-use action token
  (scope `lowspirits-cheer`). The payment runs in `resurrection_player_mutation()` with the module's preference row
  locked, and checks again what the page checked (a visit left today, the gems). A bare GET, a form sent twice, a
  form from before a new day and a forged post change nothing. The gem payment is logged with `debuglog`.
- **The companion's name in the address is checked.** It came from the URL and went into the page unchecked. It is now
  used only when it is one of the names on offer to that player (the settings' names plus the staff names the module
  always added); anything else is replaced by an offered name.
- A negative cost setting could pay the player gems; the cost is clamped at 0 (it also shows on the button).
- `rand()` was replaced by `e_rand()`.
- A visit while the spirits are already high still uses up the day's visit and takes no gems, as the original; the
  page says so with one of the `excuses2` lines.
- **Text toned down for a general audience.** The inn nav "Go upstairs with Ruby" is now "Spend time upstairs with
  Ruby". The success text said the companion "pockets your gems and pats the bed" and that the visit raised the player's
  spirits "in the oldest and best way there is"; it now says the companion "takes your gems and shows you to a quiet room upstairs" and that
  they cheer the player up "with good company, a warm meal and a few songs by the fire". Nothing else in the module
  was changed in tone. The excuse lines are the original's and are not explicit.

## Limits on Resurrection
- None known. The spirit gain is random (as in the original), so a test cannot force it; the cases around it were
  checked by setting the player's spirits first.

## Original
The unconverted module and its documentation: [`modules/lowspirits.php`](../../modules/lowspirits.php),
[`docs/modules/lowspirits.md`](../../docs/modules/lowspirits.md).
