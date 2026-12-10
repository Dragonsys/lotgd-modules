# Bank Ninja

`banknin.php` · **Category:** Forest · **Version:** 2.0.1 · **Author:** Oliver Brendel

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Lets players send all the gold they carry to the bank from the forest, for a fee, a limited number of times a day. The
forest page offers "Deposit N gold (Fee F gold, U uses left)", where the fee is `fee` percent of the gold on hand
(rounded down), N is the gold on hand less the fee and U is `uses` less today's uses. A courier (named by the `name`
setting, Berta by default) takes the gold to the bank. With no gold, or no uses left, the offer is shown greyed out
in the navigation. A new day resets the count.

## Installing on Resurrection
1. Copy `banknin.php` into the game's `modules/` folder.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `banknin` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'banknin'` to `resurrection_bundled_modules()` and
   `'banknin' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Type | Description | Default |
|---|---|---|---|
| uses | text | How often can somebody use this per day? | 99 |
| name | text | Name of the bank courier | Berta |
| fee | text | Fee in percent | 5 |

| Preference | Type | Description | Default |
|---|---|---|---|
| used | text | How often used today? | (empty) |

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/banknin/banknin.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>` at the end of the file.
- **The deposit is now a POST.** The original's Banking nav link deposited the gold on a GET of the forest
  (`forest.php?bankop=banknindeposit`). The forest page now shows a "Deposit N gold (Fee F gold, U uses left)" button
  in the page text, a form with a one-use action token (`resurrection_content_form()`) bound to the amount and fee it
  shows. The module's own page checks it (`resurrection_consume_action()`), re-checks that the player is alive, has
  gold to deposit and has a use left, makes the deposit in `resurrection_player_mutation()` and shows the courier's
  line with a "Back to the Forest" link (the original printed the line on the forest page itself). A stale or
  refused request gets `resurrection_refuse_page()` with a way back to the forest. A GET of the module page changes
  nothing. The greyed "Not enough money" and "No service left" entries stay in the navigation under Banking.
- The original's `banknin_run()` was dead code copied from another module (a "healing discount" page with undefined
  variables and a link to the lodge); it is replaced by the deposit page above.
- The `uses`, `fee` and `used` values are read as integers (settings and prefs are strings; a blank one would throw on
  PHP 8), and the fee is cast to an integer.
- The greyed "No service left" label gets its missing closing parenthesis.
- Generic wording: the `name` setting's label "Name of the nin" (Shinobi Legends wording) now reads "Name of the bank
  courier", and the dead page's title "Bank Nin" is gone. The module's name "Bank Ninja" is the author's title and is
  kept; it shows only on the Modules page.

## Limits on Resurrection
- After a deposit the player sees the module's page and clicks "Back to the Forest", instead of staying on the
  forest page.
- The button also shows wherever the game draws the forest menu (for example the healer's hut at full health), as the
  original's nav did.

## Original
The unconverted module and its documentation: [`modules/banknin.php`](../../modules/banknin.php),
[`docs/modules/banknin.md`](../../docs/modules/banknin.md).
