# Poveas's Pheasant Hunt

`poveas.php` · **Category:** Forest · **Version:** 4.0.1 · **Author:** Reznarth, Updates by Lonny Luberts

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A forest side activity: buy a hunting dog, then a bow, then arrows, then spend a few daily hunting turns
(`huntingturns`, default 5) for small random rewards (gold, experience, favor, stats, gems) or minor penalties. Each
hunt uses one arrow and rolls 1-200; some rolls make the dog want a bone (it will not hunt until one is bought) or run
away. A new day resets the hunting turns; a dragon kill takes away the dog, bow, arrows and the bone need.

## Installing on Resurrection
1. Copy `poveas.php` into the game's `modules/` folder, and `lib/poveas.php` into `modules/lib/` (the original keeps
   its page code in `modules/lib/poveas.php`, not in a `poveas/` folder; the layout is kept).
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `poveas` 4.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'poveas'` to `resurrection_bundled_modules()` and
   `'poveas' => '4.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| huntingturns | Hunting turns per day | int | 5 |
| dogcost | Dog price (gold) | int | 250 |
| bowcost | Bow price (gold) | int | 50 |
| arrowcost | Price per arrow (gold) | int | 5 |
| bonecost | Bone price (gold) | int | 2 |

| Preference | Description | Type | Default |
|---|---|---|---|
| usedhuntingturns | Hunts used today | int | 0 |
| hasdog | Owns a dog | bool | 0 |
| hasbow | Owns a bow | bool | 0 |
| arrows | Arrows carried | int | 0 |
| feedbone | Dog needs a bone | bool | 0 |

## Changes from the original
- Version raised from 3.0 to 4.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 4.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/poveas/poveas.zip>). Nothing else changed from the tested 4.0.
- Added the entry guard to both files; dropped the closing `?>` at the end of both.
- Removed the `<br>` from the author text (author text is shown escaped); it reads "Reznarth, `3Updates by Lonny Luberts".
- **Buying and hunting are now POST.** Buying the dog, the bow, a bone and hunting were GET nav links; buying arrows
  was a POST form without a token. Each is now a button (a form with a one-use action token,
  `resurrection_content_form()`), checked with `resurrection_consume_action()` and carried out in
  `resurrection_player_mutation()`; a stale or refused request gets `resurrection_refuse_page()` with a link back to
  Poveas. A GET of an action's address shows the page that offers it and changes nothing. The buttons are in the page
  body where the navs were; "Buy arrows" (which only shows the form), "Continue" and "Return to the forest" stay navs.
- **Behaviour change:** a hunt is refused unless the player has a dog and a bow, owes no bone and has a hunting turn
  left, the same conditions under which the hunt is offered (the doc's Notes: the original did not check them, so the
  address could be reopened past the daily limit).
- **Behaviour change:** the arrow quantity must be a whole number from 1 (at most 9 digits); anything else gets the
  original "Cheat?" message. The original bought fractional arrows for `1.5`, and text threw a TypeError on PHP 8.
- **Bug fix that changes what the module does:** the +1 defense roll (180) added to `$session['user']['defence']`,
  a misspelled key that does not exist (an error on Resurrection; in 1.1.2 the point was silently lost). It now adds
  to `defense`, as the text and the doc say.
- Charm, forest fights, experience and max hitpoints losses are kept at 0 or more with `max(0, ...)` (unsigned
  columns on strict MariaDB; the doc's Notes say fights and charm could go below zero).
- The two-gem news line passes the player's name as a `%s` argument instead of pasting it into the format string.
- Cast the settings and the `arrows`/`usedhuntingturns` prefs to integers where they are used in arithmetic or
  comparisons; dropped the read of the undefined `arrows` setting (it was never used).

## Limits on Resurrection
- None known beyond the above. The hunting turns reset only on a real new day (not a resurrection), as before.

## Original
The unconverted module and its documentation: [`modules/poveas.php`](../../modules/poveas.php),
[`modules/lib/poveas.php`](../../modules/lib/poveas.php), [`docs/modules/poveas.md`](../../docs/modules/poveas.md).
