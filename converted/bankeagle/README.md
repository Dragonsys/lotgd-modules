# Banking Eagle

`bankeagle.php` · **Category:** Forest · **Version:** 2.0.1 · **Author:** CortalUX - Based on Instabank by Arune.

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Adds an "Instant Bank" link in the forest. A giant eagle carries the gold on hand to the player's bank account, so the
player can bank without walking back to the village. A daily maximum can cap how much gold the eagle carries, players
past a dragon-kill limit can be refused, and an eagle picture can be shown. Players in debt at the bank cannot use it.

## Installing on Resurrection
1. Copy `bankeagle.php` and the `bankeagle/` folder into the game's `modules/` folder, and copy `images/eagle.gif` into the
   game's own `images/` folder (only needed when the "Show the Eagle image?" setting is on).
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `bankeagle` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'bankeagle'` to `resurrection_bundled_modules()` and
   `'bankeagle' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| goldbank | Allow gold banking | Yes |
| dklimit | Dragon-kill limit: players with more dragon kills are refused (0 = no limit) | 0 |
| gold | Most gold the eagle carries per player per game day (0 = no limit) | 0 |
| eagleshow | Show the eagle picture (`images/eagle.gif`) | No |

| Preference | Description | Default |
|---|---|---|
| gold | Gold the eagle carried for the player today (reset each new day) | 0 |

## Changes from the original
- Version raised from 1.2 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/bankeagle/bankeagle.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>`.
- The install and uninstall messages ("Installing Banking Eagle Module.") were removed, as the bundled modules print
  none.
- **Gem banking removed.** The original deposited gems into the `gemsinbank` preference of `bankmod` or `bankgems`.
  Resurrection's bank (`bank.php`) has only `goldinbank`, and no gem bank module is converted or bundled, so a gem
  deposit has nowhere to go. The `gembank` and `gems` settings, the `gems` preference, the gem notes and the gem code
  are gone. (The original's gem deposit was also broken: it set the gem balance to the day's deposits instead of adding
  to it, and its debug line printed the gold amount.)
- **The daily maximum really caps a deposit.** The original never reduced the first deposit of the day, and its partial
  deposit only ran once the limit was already passed (giving a negative amount). Now a deposit is cut to what is left
  of the day's maximum ("The Eagle is so tired... you can only deposit N gold."), and once the maximum is reached the
  eagle refuses ("The Eagle is too tired to carry your gold...").
- **The deposit is a POST.** The original's link (`runmodule.php?module=bankeagle`) set a flag and redirected to the
  forest, whose description then deposited the gold on a GET. Now "Instant Bank" opens a page that shows the eagle
  picture (if on) and what would be deposited, with a "Whistle for the Eagle (deposit N gold)" button: a form with a
  one-use action token bound to the amount. The deposit runs in `resurrection_player_mutation()`, which checks again
  that the player is alive, allowed by the dragon-kill limit, not in debt and has the gold; a stale or refused form
  gets `resurrection_refuse_page()` with a way back to the forest. The text of the deposit now shows on that page,
  with the new bank balance, followed by "Back to the Forest". The hidden `showmsg` preference that carried the flag is
  no longer needed and is gone.
- The deposit is also written to the debug log ("deposited N gold in the bank by eagle"), as the forest vulture does.
- The `forest-bank` case was removed: no hook of that name fires (the module never registered it either) and it only
  reported gem deposits.
- Settings and preferences are read as integers (they are strings; `''` in arithmetic is a TypeError on PHP 8), and
  gold is kept at 0 or more.
- The debt message no longer reads "you send for the Eagle" (typo for "cannot send") and lost its doubled "have have".
- The "(this sets a maximum...)" note now says it is a daily maximum.

## Limits on Resurrection
- The eagle picture `images/eagle.gif` must be copied into the game's `images/` folder (the original's readme said the
  same). Resurrection's sample server rules refuse every request under `modules/`.
- Banking from the forest lets players keep gold safe from death and PvP without going to the village, as in the
  original. `forestbankvulture` and `banknin` do the same; they work side by side.

## Original
The unconverted module and its documentation: [`modules/bankeagle.php`](../../modules/bankeagle.php),
[`modules/bankeagle/`](../../modules/bankeagle/), [`docs/modules/bankeagle.md`](../../docs/modules/bankeagle.md).
