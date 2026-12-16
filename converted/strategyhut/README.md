# The Strategy Hut

`strategyhut.php` · **Category:** Village · **Version:** 2.0.1 · **Author:** Atrus

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A small hut where Atrus gives a piece of advice about the game for a fee in gold. The village link is shown to players
without a dragon kill (and to staff); the advice is picked at random from a list of 20 tips.

## Installing on Resurrection
1. Copy `strategyhut.php` into the game's `modules/` folder.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `strategyhut` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'strategyhut'` to `resurrection_bundled_modules()` and
   `'strategyhut' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| cost | Gold a visit costs | int | 5 |
| hutloc | Where the hut is (village name) | string, 50 | the village's name |

No preferences.

## Changes from the original
- Version raised from 1.0.2 to 2.0.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/strategyhut/strategyhut.zip>). Nothing else changed from the tested 2.0.0.
- Added the entry guard; dropped the closing `?>`. `hutloc` was a `location` setting, which Resurrection refuses; it is
  now a `string` of 50 characters with the same default and follows a renamed village. The `cost` label said "per level"
  but the code always charged the flat amount; the label now says so.
- **Asking is a POST.** The "Ask for Advice" link took the gold on a GET. It is now a button in a form with the game's
  one-use action token (scope `strategyhut-ask`); the price is part of the token, so a form from before a change of the
  price is refused. A bare GET, a form sent twice and a forged post take nothing. A player without enough gold is told so
  on the page and is not charged. Each visit is logged with `debuglog`.
- **The tips were checked against Resurrection.** Two were wrong here and are changed: the tip to log in only once a
  game day "or you will be killed repeatedly" is dropped (nothing in Resurrection does that), and the tip about
  travelling between towns now says the forest is dangerous when hurt and to heal first (Resurrection has one village).
  The other 18 hold: healing and banking, PvP range, the 100 favor to resurrect, mounts and their feeding, the dragon.
  The lord of the dead's name in two tips is read from the game's `deathoverlord` setting.

## Limits on Resurrection
- The hut page itself can be opened by anyone who knows its address; only the village link is limited to players
  without a dragon kill, as in the original.

## Original
The unconverted module and its documentation: [`modules/strategyhut.php`](../../modules/strategyhut.php),
[`docs/modules/strategyhut.md`](../../docs/modules/strategyhut.md).
